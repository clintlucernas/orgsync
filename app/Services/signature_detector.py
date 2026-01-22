"""
Signature Position Detection Service
Automatically detects signature areas in PDF documents by analyzing text patterns.
"""

import sys
import json
from pypdf import PdfReader
import re


def detect_signature_positions(pdf_path):
    """
    Detect potential signature positions in a PDF by finding signature-related patterns.
    
    Args:
        pdf_path: Path to the PDF file
        
    Returns:
        dict: Contains detected signature positions for each page
    """
    try:
        reader = PdfReader(pdf_path)
        detected_positions = []
        
        for page_num, page in enumerate(reader.pages, start=1):
            # Extract text from page
            text = page.extract_text()
            
            # Get page dimensions
            page_box = page.mediabox
            page_width = float(page_box.width)
            page_height = float(page_box.height)
            
            # Search for signature-related patterns
            signature_patterns = [
                r'(?i)(signature|signed by|approved by|reviewed by)',
                r'(?i)(president|director|dean|adviser|chair|head)',
                r'_{5,}',  # Underscore lines (signature lines)
                r'(?i)(name|date|position|title)'
            ]
            
            # Find signature blocks - look for underscore lines with nearby text
            lines = text.split('\n')
            for i, line in enumerate(lines):
                # Look for underscore patterns (signature lines)
                if re.search(r'_{5,}', line):
                    # Check surrounding lines for names and titles
                    context_start = max(0, i - 2)
                    context_end = min(len(lines), i + 3)
                    context = '\n'.join(lines[context_start:context_end])
                    
                    # Check if this looks like a signature block
                    has_title = re.search(r'(?i)(president|director|dean|adviser|chair|head|officer|registrar|assessment)', context)
                    has_name = re.search(r'[A-Z][a-z]+\s+[A-Z]', context)  # Name pattern
                    
                    if has_title or has_name:
                        # Calculate more accurate Y position
                        # Signature should be ABOVE the underscore line
                        lines_from_start = i
                        lines_from_end = len(lines) - i
                        
                        # More accurate Y calculation: signatures typically in bottom 40% of page
                        # or distributed evenly if multiple signatures
                        if lines_from_end < 10:  # Near bottom
                            y_percent = 85  # Place near bottom
                        elif lines_from_start < 10:  # Near top
                            y_percent = 15  # Place near top
                        else:
                            # Middle of document
                            relative_pos = lines_from_start / len(lines)
                            y_percent = max(10, min(90, relative_pos * 100))
                        
                        # X position - check alignment based on text structure
                        # Look for label keywords to determine position
                        if re.search(r'(?i)(registrar)', line + '\n'.join(lines[max(0, i-1):min(len(lines), i+2)])):
                            x_percent = 15  # Left side
                        elif re.search(r'(?i)(assessment)', line + '\n'.join(lines[max(0, i-1):min(len(lines), i+2)])):
                            x_percent = 45  # Center
                        elif re.search(r'(?i)(student)', line + '\n'.join(lines[max(0, i-1):min(len(lines), i+2)])):
                            x_percent = 75  # Right side
                        else:
                            # Default based on indentation
                            indent = len(line) - len(line.lstrip())
                            if indent > 30:
                                x_percent = 65  # Right
                            elif indent > 10:
                                x_percent = 45  # Center  
                            else:
                                x_percent = 15  # Left
                        
                        detected_positions.append({
                            'page': page_num,
                            'percentX': x_percent,
                            'percentY': y_percent,
                            'confidence': 'high' if (has_title and has_name) else 'medium',
                            'context': line.strip()[:50]  # First 50 chars of context
                        })
        
        return {
            'success': True,
            'positions': detected_positions,
            'message': f'Found {len(detected_positions)} potential signature area(s)'
        }
        
    except Exception as e:
        return {
            'success': False,
            'positions': [],
            'message': f'Error detecting signatures: {str(e)}'
        }


def main():
    """Main entry point for signature detection."""
    if len(sys.argv) < 2:
        print(json.dumps({'success': False, 'message': 'No PDF path provided'}))
        sys.exit(1)
    
    pdf_path = sys.argv[1]
    result = detect_signature_positions(pdf_path)
    print(json.dumps(result))


if __name__ == '__main__':
    main()
