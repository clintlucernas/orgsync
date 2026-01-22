"""
PDF Signature Embedding Service
Embeds signature images into PDF documents at specified positions.
Uses pypdf for PDF manipulation and Pillow for image processing.
"""

import sys
import json
from pathlib import Path
from datetime import datetime
from pypdf import PdfReader, PdfWriter
from PIL import Image, ImageDraw, ImageFont
from io import BytesIO
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
from reportlab.lib.utils import ImageReader
import base64


def create_signature_overlay(signature_data, signer_name, signed_date, page_width, page_height):
    """
    Create a signature overlay with the signature image, signer name, and date.
    
    Args:
        signature_data: Base64 encoded signature image
        signer_name: Name of the person signing
        signed_date: Date and time of signing
        page_width: Width of the PDF page
        page_height: Height of the PDF page
    
    Returns:
        BytesIO object containing the overlay PDF
    """
    # Decode base64 signature
    import base64
    if ',' in signature_data:
        signature_data = signature_data.split(',')[1]
    
    img_data = base64.b64decode(signature_data)
    signature_img = Image.open(BytesIO(img_data))
    
    # Convert to RGB if needed
    if signature_img.mode != 'RGB':
        signature_img = signature_img.convert('RGB')
    
    # Calculate signature dimensions (maintain aspect ratio)
    sig_width = 200
    sig_height = int(signature_img.height * (sig_width / signature_img.width))
    
    # Create overlay PDF in memory
    packet = BytesIO()
    c = canvas.Canvas(packet, pagesize=(page_width, page_height))
    
    # Save signature image temporarily
    temp_img = BytesIO()
    signature_img.save(temp_img, format='PNG')
    temp_img.seek(0)
    
    return packet, temp_img, sig_width, sig_height


def embed_signature(pdf_path, output_path, signatures_data, signer_name, signed_date):
    """
    Embed signatures with text OVERLAYED on signature image.
    Text appears ON TOP of the signature, similar to official document signing style.
    Ensures ALL pages are preserved and accessible in the output PDF.
    
    Args:
        pdf_path: Path to the source PDF file
        output_path: Path where the signed PDF will be saved
        signatures_data: List of signature data with positions
        signer_name: Name of the signer
        signed_date: Date and time of signing
    
    Returns:
        dict: Success status and message
    """
    try:
        reader = PdfReader(pdf_path)
        writer = PdfWriter()
        
        total_pages = len(reader.pages)
        
        # Clone ALL pages from the original PDF first to preserve document structure
        writer.clone_document_from_reader(reader)

        # Process each page that needs a signature
        for page_num in range(total_pages):
            page = writer.pages[page_num]
            page_box = page.mediabox
            page_width = float(page_box.width)
            page_height = float(page_box.height)

            # Find ALL signatures for this page (support multiple signatures per page)
            signatures_for_page = [sig for sig in signatures_data if sig.get('page', 1) == page_num + 1]

            if signatures_for_page:
                for signature_for_page in signatures_for_page:
                    percent_x = signature_for_page.get('percentX', 50)
                    percent_y = signature_for_page.get('percentY', 50)
                    signature_data = signature_for_page.get('signature', '')

                    # ===== Create signature overlay with text ON TOP of signature =====
                    packet = BytesIO()
                    c = canvas.Canvas(packet, pagesize=(page_width, page_height))

                    # Decode signature image
                    sig_data = signature_data
                    if ',' in sig_data:
                        sig_data = sig_data.split(',')[1]
                    img_data = base64.b64decode(sig_data)
                    signature_img = Image.open(BytesIO(img_data))

                    if signature_img.mode not in ('RGB', 'RGBA'):
                        signature_img = signature_img.convert('RGBA')

                    temp_img = BytesIO()
                    signature_img.save(temp_img, format='PNG')
                    temp_img.seek(0)

                    # Calculate signature dimensions - larger for visibility
                    sig_width = 150
                    sig_height = int(signature_img.height * (sig_width / signature_img.width))

                    # Calculate actual position - EXACT position where user placed the signature
                    # PDF coordinate system: origin at bottom-left, Y increases upward
                    # Web coordinate system: origin at top-left, Y increases downward
                    # percentX/percentY are from user's click position in web coordinates
                    x_pos = (percent_x / 100) * page_width
                    y_pos = page_height - ((percent_y / 100) * page_height) - sig_height

                    # Draw signature image FIRST (bottom layer)
                    img_reader = ImageReader(temp_img)
                    c.drawImage(img_reader, x_pos, y_pos, width=sig_width, height=sig_height,
                               mask='auto', preserveAspectRatio=True)

                    # ===== OVERLAY TEXT ON TOP OF SIGNATURE =====
                    # Position text to overlay on the signature image (centered on signature)
                    text_center_x = x_pos + (sig_width / 2)
                    text_overlay_y = y_pos + (sig_height / 2)  # Center vertically on signature

                    # "SIGNED [Name]" - Red color with reduced opacity for subtle visibility
                    c.setFillColorRGB(1, 0, 0)  # Red text
                    c.setFillAlpha(0.65)  # Reduced opacity for less visibility
                    c.setFont("Helvetica", 11)
                    signed_text = f"SIGNED {signer_name}"
                    c.drawCentredString(text_center_x, text_overlay_y, signed_text)

                    # Date/time below the SIGNED text but still overlayed on signature area
                    c.setFillColorRGB(1, 0, 0)  # Red text
                    c.setFillAlpha(0.65)  # Reduced opacity for consistency
                    c.setFont("Helvetica", 10)
                    c.drawCentredString(text_center_x, text_overlay_y - 14, signed_date)

                    c.save()

                    # Merge signature overlay onto the cloned page
                    packet.seek(0)
                    overlay_pdf = PdfReader(packet)
                    page.merge_page(overlay_pdf.pages[0])

        # Write output - all pages are already in writer from clone_document_from_reader
        with open(output_path, 'wb') as output_file:
            writer.write(output_file)

        return {
            'success': True,
            'message': f'Successfully signed PDF ({total_pages} pages) with embedded signature: {output_path}',
            'output_path': output_path,
            'total_pages': total_pages
        }

    except Exception as e:
        return {
            'success': False,
            'message': f'Error signing PDF: {str(e)}',
            'error': str(e)
        }


def main():
    """
    Main entry point for the script.
    Expects JSON input via command line argument or file path starting with @.
    """
    if len(sys.argv) < 2:
        print(json.dumps({
            'success': False,
            'message': 'Missing input data'
        }))
        sys.exit(1)
    
    try:
        # Check if input is a file path (starts with @)
        arg = sys.argv[1]
        if arg.startswith('@'):
            # Read from file
            file_path = arg[1:]
            with open(file_path, 'r') as f:
                input_data = json.load(f)
        else:
            # Parse input JSON from argument
            input_data = json.loads(arg)
        
        pdf_path = input_data['pdf_path']
        output_path = input_data['output_path']
        signatures = input_data['signatures']
        signer_name = input_data['signer_name']
        signed_date = input_data['signed_date']
        
        # Embed signature
        result = embed_signature(pdf_path, output_path, signatures, signer_name, signed_date)
        
        # Output result as JSON
        print(json.dumps(result))
        
    except Exception as e:
        print(json.dumps({
            'success': False,
            'message': f'Script error: {str(e)}',
            'error': str(e)
        }))
        sys.exit(1)


if __name__ == '__main__':
    main()
