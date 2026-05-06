import PyPDF2

def extract_pdf_text(file_path):
    try:
        with open(file_path, 'rb') as file:
            reader = PyPDF2.PdfReader(file)
            text = ""
            # Extract pages 10-20 to see tuition and aid
            for i in range(10, min(30, len(reader.pages))):
                text += f"--- Page {i+1} ---\n"
                text += reader.pages[i].extract_text()
                text += "\n"
            return text
    except Exception as e:
        return str(e)

if __name__ == "__main__":
    pdf_path = r"d:\student eu\scholarship-platform\public\build\assets\CDS 2025-2026 UNH Published 3.6.26_0.pdf"
    text = extract_pdf_text(pdf_path)
    with open('unh_extract.txt', 'w', encoding='utf-8') as f:
        f.write(text)
    print("Extracted text saved to unh_extract.txt")
