from fastapi import FastAPI, HTTPException, File, UploadFile
from fastapi.responses import FileResponse
from pydantic import BaseModel
from typing import Optional
import PyPDF2
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from PIL import Image
import io
import os
import hashlib
from datetime import datetime
import uvicorn

app = FastAPI(title="OrgSync+ Signature API", version="1.0.0")

class SignatureRequest(BaseModel):
    document_path: str
    signer_name: str
    signer_role: str
    signature_date: Optional[str] = None
    page_number: Optional[int] = -1  # -1 means last page
    x_position: Optional[float] = 50
    y_position: Optional[float] = 50

class SignatureResponse(BaseModel):
    success: bool
    signed_document_path: str
    signature_hash: str
    message: str

def generate_signature_hash(signer_name: str, signer_role: str, timestamp: str) -> str:
    """Generate a unique hash for the signature"""
    data = f"{signer_name}|{signer_role}|{timestamp}"
    return hashlib.sha256(data.encode()).hexdigest()

def create_signature_overlay(signer_name: str, signer_role: str, signature_date: str, 
                             page_width: float, page_height: float,
                             x_pos: float, y_pos: float) -> io.BytesIO:
    """Create a PDF overlay with signature information"""
    packet = io.BytesIO()
    can = canvas.Canvas(packet, pagesize=(page_width, page_height))
    
    # Set font
    can.setFont("Helvetica-Bold", 10)
    
    # Draw signature box border
    can.setStrokeColorRGB(0, 0, 0)
    can.setLineWidth(1)
    box_width = 200
    box_height = 60
    can.rect(x_pos, y_pos, box_width, box_height)
    
    # Add signature content
    can.setFont("Helvetica", 8)
    can.drawString(x_pos + 5, y_pos + box_height - 15, "Digitally Signed By:")
    
    can.setFont("Helvetica-Bold", 10)
    can.drawString(x_pos + 5, y_pos + box_height - 30, signer_name)
    
    can.setFont("Helvetica", 8)
    can.drawString(x_pos + 5, y_pos + box_height - 43, f"Role: {signer_role}")
    can.drawString(x_pos + 5, y_pos + box_height - 55, f"Date: {signature_date}")
    
    can.save()
    packet.seek(0)
    return packet

@app.post("/api/sign-document", response_model=SignatureResponse)
async def sign_document(request: SignatureRequest):
    """
    Add a digital signature to a PDF document
    """
    try:
        # Validate that the document exists
        if not os.path.exists(request.document_path):
            raise HTTPException(status_code=404, detail=f"Document not found: {request.document_path}")
        
        # Set signature date
        signature_date = request.signature_date or datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        
        # Generate signature hash
        sig_hash = generate_signature_hash(request.signer_name, request.signer_role, signature_date)
        
        # Read the original PDF
        with open(request.document_path, 'rb') as file:
            pdf_reader = PyPDF2.PdfReader(file)
            pdf_writer = PyPDF2.PdfWriter()
            
            # Determine which page to sign
            total_pages = len(pdf_reader.pages)
            page_to_sign = request.page_number if request.page_number > 0 else total_pages - 1
            
            if page_to_sign >= total_pages:
                page_to_sign = total_pages - 1
            
            # Get page dimensions
            page = pdf_reader.pages[page_to_sign]
            page_width = float(page.mediabox.width)
            page_height = float(page.mediabox.height)
            
            # Create signature overlay
            overlay_packet = create_signature_overlay(
                request.signer_name,
                request.signer_role,
                signature_date,
                page_width,
                page_height,
                request.x_position,
                request.y_position
            )
            
            overlay_pdf = PyPDF2.PdfReader(overlay_packet)
            
            # Merge pages
            for i in range(total_pages):
                current_page = pdf_reader.pages[i]
                
                # Add signature overlay to the specified page
                if i == page_to_sign:
                    current_page.merge_page(overlay_pdf.pages[0])
                
                pdf_writer.add_page(current_page)
            
            # Generate output path
            directory = os.path.dirname(request.document_path)
            filename = os.path.basename(request.document_path)
            name, ext = os.path.splitext(filename)
            signed_filename = f"{name}_signed_{sig_hash[:8]}{ext}"
            signed_path = os.path.join(directory, signed_filename)
            
            # Write the signed PDF
            with open(signed_path, 'wb') as output_file:
                pdf_writer.write(output_file)
        
        return SignatureResponse(
            success=True,
            signed_document_path=signed_path,
            signature_hash=sig_hash,
            message=f"Document signed successfully by {request.signer_name}"
        )
    
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Error signing document: {str(e)}")

@app.get("/api/health")
async def health_check():
    """Health check endpoint"""
    return {"status": "healthy", "service": "OrgSync+ Signature API"}

@app.get("/api/verify-signature/{signature_hash}")
async def verify_signature(signature_hash: str):
    """Verify a signature hash"""
    # This is a placeholder - in production, you'd check against a database
    return {
        "valid": True,
        "signature_hash": signature_hash,
        "message": "Signature verification endpoint"
    }

if __name__ == "__main__":
    uvicorn.run(app, host="127.0.0.1", port=8001)
