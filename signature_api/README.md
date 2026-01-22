# OrgSync+ Signature API

FastAPI service for adding digital signatures to PDF documents.

## Installation

1. Create a virtual environment:
```bash
python -m venv venv
```

2. Activate the virtual environment:
```bash
# Windows
.\venv\Scripts\activate

# Linux/Mac
source venv/bin/activate
```

3. Install dependencies:
```bash
pip install -r requirements.txt
```

## Running the Server

```bash
python main.py
```

The API will be available at `http://127.0.0.1:8001`

## API Documentation

Once running, visit:
- Swagger UI: `http://127.0.0.1:8001/docs`
- ReDoc: `http://127.0.0.1:8001/redoc`

## Endpoints

### POST /api/sign-document
Add a digital signature to a PDF document.

**Request Body:**
```json
{
  "document_path": "C:/path/to/document.pdf",
  "signer_name": "John Doe",
  "signer_role": "Adviser",
  "signature_date": "2025-12-06 14:30:00",
  "page_number": -1,
  "x_position": 50,
  "y_position": 50
}
```

**Response:**
```json
{
  "success": true,
  "signed_document_path": "C:/path/to/document_signed_abc12345.pdf",
  "signature_hash": "abc123...",
  "message": "Document signed successfully by John Doe"
}
```

### GET /api/health
Health check endpoint.

### GET /api/verify-signature/{signature_hash}
Verify a signature hash (placeholder for future implementation).
