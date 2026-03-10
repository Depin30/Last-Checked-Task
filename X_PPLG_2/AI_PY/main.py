import google as genai

# ambil model
genai.GenerativeModel("gemini-3-flash-preview")

# menggunakan key API sendiri
genai.configure(api_key="AIzaSyD8ugdCkUJq1RZ3nD6Hf8c4feQu95PqgB4")

# pertanyaan
ask = input("mau tanya apa?")

# mengolah isi dari pertanyaan
response = model.generate_content(ask)

#output
print(response.text)