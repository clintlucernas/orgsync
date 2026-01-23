<?php

namespace App\Services;

use setasign\Fpdi\Fpdi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/**
 * PDF Signature Service - Pure PHP Implementation
 * 
 * This service handles digital signature overlays on PDF documents
 * using FPDI library - compatible with shared hosting (no Python required)
 */
class PdfSignatureService
{
    /**
     * Generate a unique hash for the signature
     */
    public function generateSignatureHash(string $signerName, string $signerRole, string $timestamp): string
    {
        $data = "{$signerName}|{$signerRole}|{$timestamp}";
        return hash('sha256', $data);
    }

    /**
     * Add a digital signature overlay to a PDF document (for SignatureController routing)
     *
     * @param string $documentPath Full path to the original PDF document
     * @param string $signerName Name of the person signing
     * @param string $signerRole Role of the signer (Adviser, SAS Staff, etc.)
     * @param string|null $signatureDate Date/time of signature
     * @param int $pageNumber Page to sign (-1 for last page)
     * @param float $xPosition X position for signature box
     * @param float $yPosition Y position for signature box
     * @return array Result with success status, signed path, and hash
     */
    public function signDocument(
        string $documentPath,
        string $signerName,
        string $signerRole,
        ?string $signatureDate = null,
        int $pageNumber = -1,
        float $xPosition = 50,
        float $yPosition = 50
    ): array {
        try {
            // Validate document exists
            if (!file_exists($documentPath)) {
                throw new \Exception("Document not found: {$documentPath}");
            }

            // Set signature date
            $signatureDate = $signatureDate ?? now()->format('Y-m-d H:i:s');

            // Generate signature hash
            $signatureHash = $this->generateSignatureHash($signerName, $signerRole, $signatureDate);

            // Create FPDI instance
            $pdf = new Fpdi();
            
            // Get total page count
            $pageCount = $pdf->setSourceFile($documentPath);
            
            // Determine which page to sign
            $pageToSign = $pageNumber > 0 ? $pageNumber : $pageCount;
            if ($pageToSign > $pageCount) {
                $pageToSign = $pageCount;
            }

            // Import all pages
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);
                
                // Add page with same orientation
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                
                // Use the imported page
                $pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
                
                // Add signature on the designated page
                if ($i === $pageToSign) {
                    $this->addSignatureOverlay(
                        $pdf,
                        $signerName,
                        $signerRole,
                        $signatureDate,
                        $xPosition,
                        $yPosition
                    );
                }
            }

            // Generate output path
            $directory = dirname($documentPath);
            $filename = basename($documentPath);
            $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $signedFilename = "{$nameWithoutExt}_signed_" . substr($signatureHash, 0, 8) . ".{$extension}";
            $signedPath = $directory . DIRECTORY_SEPARATOR . $signedFilename;

            // Save the signed PDF
            $pdf->Output($signedPath, 'F');

            Log::info("Document signed successfully", [
                'original' => $documentPath,
                'signed' => $signedPath,
                'signer' => $signerName,
                'role' => $signerRole
            ]);

            return [
                'success' => true,
                'signed_document_path' => $signedPath,
                'signature_hash' => $signatureHash,
                'message' => "Document signed successfully by {$signerName}"
            ];

        } catch (\Exception $e) {
            Log::error("Error signing document: " . $e->getMessage(), [
                'document' => $documentPath,
                'signer' => $signerName,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'signed_document_path' => null,
                'signature_hash' => null,
                'message' => "Error signing document: " . $e->getMessage()
            ];
        }
    }

    /**
     * Add signature overlay box to the PDF
     */
    private function addSignatureOverlay(
        Fpdi $pdf,
        string $signerName,
        string $signerRole,
        string $signatureDate,
        float $xPosition,
        float $yPosition
    ): void {
        // Signature box dimensions (in mm for FPDI)
        $boxWidth = 55;
        $boxHeight = 18;

        // Convert positions (assuming they come in points, convert to mm)
        // 1 point = 0.352778 mm
        $x = $xPosition * 0.352778;
        $y = $yPosition * 0.352778;

        // Ensure signature box stays within page bounds
        $pageWidth = $pdf->GetPageWidth();
        $pageHeight = $pdf->GetPageHeight();
        
        if ($x + $boxWidth > $pageWidth) {
            $x = $pageWidth - $boxWidth - 5;
        }
        if ($y + $boxHeight > $pageHeight) {
            $y = $pageHeight - $boxHeight - 5;
        }
        if ($x < 5) $x = 5;
        if ($y < 5) $y = 5;

        // Draw signature box border
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.3);
        $pdf->Rect($x, $y, $boxWidth, $boxHeight);

        // Set fill color for header
        $pdf->SetFillColor(240, 240, 240);
        $pdf->Rect($x, $y, $boxWidth, 4, 'F');

        // Add "Digitally Signed By:" header
        $pdf->SetFont('Helvetica', '', 6);
        $pdf->SetTextColor(100, 100, 100);
        $pdf->SetXY($x + 1, $y + 0.5);
        $pdf->Cell($boxWidth - 2, 3, 'Digitally Signed By:', 0, 0, 'L');

        // Add signer name (bold)
        $pdf->SetFont('Helvetica', 'B', 8);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY($x + 1, $y + 4.5);
        $pdf->Cell($boxWidth - 2, 4, $this->truncateText($signerName, 30), 0, 0, 'L');

        // Add role
        $pdf->SetFont('Helvetica', '', 6);
        $pdf->SetTextColor(60, 60, 60);
        $pdf->SetXY($x + 1, $y + 9);
        $pdf->Cell($boxWidth - 2, 3, 'Role: ' . $signerRole, 0, 0, 'L');

        // Add date
        $pdf->SetXY($x + 1, $y + 13);
        $pdf->Cell($boxWidth - 2, 3, 'Date: ' . $signatureDate, 0, 0, 'L');
    }

    /**
     * Truncate text to fit within signature box
     */
    private function truncateText(string $text, int $maxLength): string
    {
        if (strlen($text) <= $maxLength) {
            return $text;
        }
        return substr($text, 0, $maxLength - 3) . '...';
    }

    /**
     * Verify a signature hash
     */
    public function verifySignature(string $signerName, string $signerRole, string $timestamp, string $hash): bool
    {
        $expectedHash = $this->generateSignatureHash($signerName, $signerRole, $timestamp);
        return hash_equals($expectedHash, $hash);
    }

    /**
     * Detect signature positions in a PDF document
     * Returns default positions for signature placement
     *
     * @param string $pdfPath Path to PDF in storage
     * @return array Detected signature positions
     */
    public function detectSignaturePositions($pdfPath)
    {
        try {
            $fullPdfPath = Storage::disk('public')->path($pdfPath);
            
            if (!file_exists($fullPdfPath)) {
                throw new \Exception("PDF file not found: {$fullPdfPath}");
            }
            
            // Use FPDI to get page info
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullPdfPath);
            
            // Get last page dimensions
            $templateId = $pdf->importPage($pageCount);
            $size = $pdf->getTemplateSize($templateId);
            
            // Return default signature positions (bottom of last page)
            $positions = [];
            for ($i = 1; $i <= 4; $i++) {
                $positions[] = [
                    'page' => $pageCount,
                    'x' => 50 + (($i - 1) % 2) * 220,
                    'y' => $size['height'] - 100 - (floor(($i - 1) / 2) * 80),
                    'role' => $this->getRoleBySequence($i)
                ];
            }
            
            return [
                'success' => true, 
                'positions' => $positions, 
                'page_count' => $pageCount,
                'page_width' => $size['width'],
                'page_height' => $size['height']
            ];
            
        } catch (\Exception $e) {
            Log::error("Signature detection failed", ['error' => $e->getMessage()]);
            return ['success' => false, 'positions' => [], 'message' => $e->getMessage()];
        }
    }

    /**
     * Scan all event documents for signature placeholders upon upload
     * Detects and stores signature positions for each signatory role
     * 
     * @param array $documents Array of document paths keyed by document type
     * @param string $organizationType Type of organization (unified/departmental)
     * @return array Detected signature data for each document and role
     */
    public function scanEventDocumentsForSignatures(array $documents, string $organizationType = 'unified'): array
    {
        $signatureData = [];
        
        try {
            // Define required signatory roles based on organization type
            $signatoryRoles = $organizationType === 'departmental' 
                ? ['adviser', 'college_dean', 'sas', 'campus_director']
                : ['adviser', 'sas', 'campus_director'];
            
            // Scan each document
            foreach ($documents as $documentType => $documentPath) {
                if (empty($documentPath) || !Storage::disk('public')->exists($documentPath)) {
                    continue;
                }
                
                $fullPath = Storage::disk('public')->path($documentPath);
                
                // Get PDF page information
                try {
                    $pdf = new Fpdi();
                    $pageCount = $pdf->setSourceFile($fullPath);
                    $templateId = $pdf->importPage($pageCount);
                    $size = $pdf->getTemplateSize($templateId);
                    
                    // Detect signature positions for each role
                    $documentSignatures = [];
                    foreach ($signatoryRoles as $index => $role) {
                        $position = $this->getSignaturePositionForRole(
                            ucfirst(str_replace('_', ' ', $role)),
                            $size['width'],
                            $size['height']
                        );
                        
                        $documentSignatures[$role] = [
                            'role' => $role,
                            'page' => $pageCount,
                            'position' => $position,
                            'detected_at' => now()->toDateTimeString(),
                            'ready_for_signature' => true
                        ];
                    }
                    
                    $signatureData[$documentType] = [
                        'document_path' => $documentPath,
                        'page_count' => $pageCount,
                        'page_width' => $size['width'],
                        'page_height' => $size['height'],
                        'signatures' => $documentSignatures,
                        'scanned_at' => now()->toDateTimeString()
                    ];
                    
                } catch (\Exception $e) {
                    Log::warning("Failed to scan document for signatures: {$documentType}", [
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            return [
                'success' => true,
                'signature_data' => $signatureData,
                'organization_type' => $organizationType,
                'roles_detected' => $signatoryRoles
            ];
            
        } catch (\Exception $e) {
            Log::error('Document scanning failed', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'signature_data' => [],
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get role name by sequence order
     */
    private function getRoleBySequence(int $sequence): string
    {
        $roles = [
            1 => 'Adviser',
            2 => 'College Dean',
            3 => 'Campus Director'
        ];
        return $roles[$sequence] ?? 'Unknown';
    }
    
    /**
     * Get standard signature position for a specific role
     * This defines where each signatory's signature should appear on the document
     *
     * @param string $role The role (Adviser, College Dean, Campus Director)
     * @param float $pageWidth Width of the PDF page in points
     * @param float $pageHeight Height of the PDF page in points
     * @return array Position data ['x' => float, 'y' => float, 'percentX' => float, 'percentY' => float]
     */
    public function getSignaturePositionForRole(string $role, float $pageWidth = 612, float $pageHeight = 792): array
    {
        // Standard A4/Letter page positions (in percentages for responsive placement)
        // Signature positions are typically at the bottom of the document
        // Adviser: Left side, College Dean: Center, Campus Director: Right side
        $positions = [
            'Adviser' => [
                'x' => $pageWidth * 0.10,  // 10% from left
                'y' => $pageHeight * 0.82, // 82% from top (near bottom)
                'percentX' => 10,
                'percentY' => 82,
                'label' => 'Adviser'
            ],
            'College Dean' => [
                'x' => $pageWidth * 0.38,  // 38% from left (center-left)
                'y' => $pageHeight * 0.82, // 82% from top
                'percentX' => 38,
                'percentY' => 82,
                'label' => 'College Dean'
            ],
            'Campus Director' => [
                'x' => $pageWidth * 0.66,  // 66% from left (right side)
                'y' => $pageHeight * 0.82, // 82% from top
                'percentX' => 66,
                'percentY' => 82,
                'label' => 'Campus Director'
            ],
            // For SAS Staff (view-only, but keeping for backwards compatibility)
            'SAS Staff' => [
                'x' => $pageWidth * 0.38,
                'y' => $pageHeight * 0.90,
                'percentX' => 38,
                'percentY' => 90,
                'label' => 'SAS Staff'
            ]
        ];
        
        // Normalize role name
        $normalizedRole = $this->normalizeRoleName($role);
        
        return $positions[$normalizedRole] ?? $positions['Adviser'];
    }
    
    /**
     * Normalize role name to standard format
     */
    private function normalizeRoleName(string $role): string
    {
        $roleMap = [
            'adviser' => 'Adviser',
            'advisor' => 'Adviser',
            'college_dean' => 'College Dean',
            'college dean' => 'College Dean',
            'dean' => 'College Dean',
            'campus_director' => 'Campus Director',
            'campus director' => 'Campus Director',
            'director' => 'Campus Director',
            'sas' => 'SAS Staff',
            'sas_staff' => 'SAS Staff',
            'sas staff' => 'SAS Staff'
        ];
        
        $lowerRole = strtolower(trim($role));
        return $roleMap[$lowerRole] ?? $role;
    }
    
    /**
     * Detect the signatory position on a document based on the user's role
     * Returns the appropriate coordinates for signature placement
     *
     * @param string $pdfPath Path to PDF in storage
     * @param string $userRole The user's role (Adviser, College Dean, Campus Director)
     * @return array Position data with coordinates and page info
     */
    public function detectSignatoryPosition(string $pdfPath, string $userRole): array
    {
        try {
            $fullPdfPath = Storage::disk('public')->path($pdfPath);
            
            if (!file_exists($fullPdfPath)) {
                throw new \Exception("PDF file not found: {$fullPdfPath}");
            }
            
            // Use FPDI to get page info
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullPdfPath);
            
            // Get last page dimensions (signatures typically go on last page)
            $templateId = $pdf->importPage($pageCount);
            $size = $pdf->getTemplateSize($templateId);
            
            // Get position for this role
            $position = $this->getSignaturePositionForRole($userRole, $size['width'], $size['height']);
            
            return [
                'success' => true,
                'position' => $position,
                'page' => $pageCount,
                'page_count' => $pageCount,
                'page_width' => $size['width'],
                'page_height' => $size['height'],
                'role' => $this->normalizeRoleName($userRole),
                'message' => "Signature position detected for {$userRole}"
            ];
            
        } catch (\Exception $e) {
            Log::error("Signatory position detection failed", [
                'pdf' => $pdfPath,
                'role' => $userRole,
                'error' => $e->getMessage()
            ]);
            
            // Return default position
            return [
                'success' => false,
                'position' => $this->getSignaturePositionForRole($userRole),
                'page' => 1,
                'page_count' => 1,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Embed signature with automatic role-based positioning
     *
     * @param string $pdfPath Path to original PDF in storage
     * @param string $signatureBase64 Base64 encoded signature image
     * @param string $signerName Name of the signer
     * @param string $signerRole Role of the signer
     * @param string $date Date of signing
     * @param array|null $customPosition Optional custom position override
     * @param bool $includeSignerInfo Whether to include signer name/role/date text under the signature
     * @return string|null Path to signed PDF, null if failed
     */
    public function embedSignatureWithRoleDetection(
        string $pdfPath,
        string $signatureBase64,
        string $signerName,
        string $signerRole,
        string $date,
        ?array $customPosition = null,
        bool $includeSignerInfo = true
    ): ?string {
        try {
            $fullPdfPath = Storage::disk('public')->path($pdfPath);
            
            if (!file_exists($fullPdfPath)) {
                throw new \Exception("PDF file not found: {$fullPdfPath}");
            }
            
            // Generate output path for signed PDF
            $pathInfo = pathinfo($pdfPath);
            $timestamp = time();
            $roleSlug = strtolower(str_replace(' ', '_', $signerRole));
            $signedFilename = $pathInfo['filename'] . '_signed_' . $roleSlug . '_' . $timestamp . '.pdf';
            $signedPath = $pathInfo['dirname'] . '/' . $signedFilename;
            $fullSignedPath = Storage::disk('public')->path($signedPath);
            
            // Decode signature image
            $signatureImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureBase64));
            
            if (!$signatureImage) {
                throw new \Exception("Invalid signature image data");
            }
            
            // Save signature to temp file
            $tempSignaturePath = sys_get_temp_dir() . '/sig_' . uniqid() . '.png';
            file_put_contents($tempSignaturePath, $signatureImage);
            
            // Create FPDI instance
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullPdfPath);
            
            // Get position based on role or use custom position
            $size = null;
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);
                
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
                
                // Add signature on last page
                if ($i === $pageCount) {
                    // Get role-based position or use custom position
                    $position = $customPosition ?? $this->getSignaturePositionForRole($signerRole, $size['width'], $size['height']);
                    
                    // Calculate actual position
                    $x = isset($position['percentX']) 
                        ? ($position['percentX'] / 100) * $size['width']
                        : $position['x'];
                    $y = isset($position['percentY'])
                        ? ($position['percentY'] / 100) * $size['height']
                        : $position['y'];
                    
                    // Add signature image (40mm wide, auto height)
                    $pdf->Image($tempSignaturePath, $x, $y, 40);
                    
                    // Add signer info below signature (optional)
                    if ($includeSignerInfo) {
                        $pdf->SetFont('Helvetica', 'B', 8);
                        $pdf->SetTextColor(0, 0, 0);
                        $pdf->SetXY($x, $y + 15);
                        $pdf->Cell(40, 4, $signerName, 0, 1, 'C');
                        
                        $pdf->SetFont('Helvetica', '', 7);
                        $pdf->SetXY($x, $y + 19);
                        $pdf->Cell(40, 3, $this->normalizeRoleName($signerRole), 0, 1, 'C');
                        
                        $pdf->SetXY($x, $y + 22);
                        $pdf->Cell(40, 3, $date, 0, 0, 'C');
                    }
                }
            }            
            // Save signed PDF
            $pdf->Output($fullSignedPath, 'F');
            
            // Clean up temp file
            if (file_exists($tempSignaturePath)) {
                unlink($tempSignaturePath);
            }
            
            Log::info('PDF signed with role-based positioning', [
                'original' => $pdfPath,
                'signed' => $signedPath,
                'signer' => $signerName,
                'role' => $signerRole
            ]);
            
            return $signedPath;
            
        } catch (\Exception $e) {
            Log::error('Error in embedSignatureWithRoleDetection', [
                'pdf' => $pdfPath,
                'role' => $signerRole,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    
    /**
     * Embed signature image into PDF at specified position (for AdviserController)
     *
     * @param string $pdfPath Path to original PDF in storage
     * @param string $signatureBase64 Base64 encoded signature image
     * @param array $position Position data ['x' => int, 'y' => int, 'percentX' => float, 'percentY' => float, 'page' => int]
     * @param string $adviserName Name of the adviser signing
     * @param string $date Date of signing
     * @param bool $includeSignerInfo Whether to include signer name/date under the signature
     * @return string|null Path to signed PDF, null if failed
     */
    public function embedSignature($pdfPath, $signatureBase64, $position, $adviserName, $date, bool $includeSignerInfo = true)
    {
        try {
            // Get full path to original PDF
            $fullPdfPath = Storage::disk('public')->path($pdfPath);
            
            if (!file_exists($fullPdfPath)) {
                throw new \Exception("PDF file not found: {$fullPdfPath}");
            }
            
            // Generate output path for signed PDF
            $pathInfo = pathinfo($pdfPath);
            $timestamp = time();
            $signedFilename = $pathInfo['filename'] . '_signed_' . $timestamp . '.pdf';
            $signedPath = $pathInfo['dirname'] . '/' . $signedFilename;
            $fullSignedPath = Storage::disk('public')->path($signedPath);
            
            // Decode signature image
            $signatureImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureBase64));
            
            if (!$signatureImage) {
                throw new \Exception("Invalid signature image data");
            }
            
            // Save signature to temp file
            $tempSignaturePath = sys_get_temp_dir() . '/sig_' . uniqid() . '.png';
            file_put_contents($tempSignaturePath, $signatureImage);
            
            // Create FPDI instance
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullPdfPath);
            
            $targetPage = $position['page'] ?? 1;
            
            // Import all pages
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);
                
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId, 0, 0, $size['width'], $size['height']);
                
                // Add signature image on target page
                if ($i === $targetPage) {
                    // Calculate position from percentages
                    $x = ($position['percentX'] / 100) * $size['width'];
                    $y = ($position['percentY'] / 100) * $size['height'];
                    
                    // Add signature image (40mm wide, auto height)
                    $pdf->Image($tempSignaturePath, $x, $y, 40);
                    
                    // Add signer info below signature (optional)
                    if ($includeSignerInfo) {
                        $pdf->SetFont('Helvetica', '', 7);
                        $pdf->SetTextColor(0, 0, 0);
                        $pdf->SetXY($x, $y + 15);
                        $pdf->Cell(40, 4, $adviserName, 0, 1, 'C');
                        $pdf->SetXY($x, $y + 19);
                        $pdf->Cell(40, 4, $date, 0, 0, 'C');
                    }
                }
            }            
            // Save signed PDF
            $pdf->Output($fullSignedPath, 'F');
            
            // Clean up temp file
            if (file_exists($tempSignaturePath)) {
                unlink($tempSignaturePath);
            }
            
            Log::info('PDF signed successfully', [
                'original' => $pdfPath,
                'signed' => $signedPath
            ]);
            
            return $signedPath;
            
        } catch (\Exception $e) {
            Log::error('Error in embedSignature', [
                'pdf' => $pdfPath,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    
    /**
     * Embed multiple signatures into a PDF (for multiple documents)
     *
     * @param array $documents Array of ['path' => string, 'signature' => string, 'position' => array]
     * @param string $adviserName
     * @param string $date
     * @return array Array of signed PDF paths
     */
    public function embedMultipleSignatures($documents, $adviserName, $date)
    {
        $signedDocuments = [];
        
        foreach ($documents as $doc) {
            try {
                // Decide whether to include signer name/date: if signature is an image (data URL) do NOT include the name/date
                $isImageSignature = is_string($doc['signature']) && str_starts_with($doc['signature'], 'data:image');
                $signedPath = $this->embedSignature(
                    $doc['path'],
                    $doc['signature'],
                    $doc['position'],
                    $adviserName,
                    $date,
                    !$isImageSignature // includeSignerInfo = false when signature is image
                );
                
                // If signing succeeded (not null), use signed path; otherwise keep original
                $finalPath = $signedPath ?? $doc['path'];
                
                $signedDocuments[] = [
                    'original' => $doc['path'],
                    'signed' => $finalPath,
                    'type' => $doc['type'] ?? 'unknown',
                    'successfully_signed' => ($signedPath !== null)
                ];
            } catch (\Exception $e) {
                Log::error('Failed to sign document: ' . $doc['path'], [
                    'error' => $e->getMessage()
                ]);
                
                // Use original path if signing completely failed
                $signedDocuments[] = [
                    'original' => $doc['path'],
                    'signed' => $doc['path'],
                    'type' => $doc['type'] ?? 'unknown',
                    'successfully_signed' => false
                ];
            }
        }
        
        return $signedDocuments;
    }
}