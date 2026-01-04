import google.generativeai as genai
from flask import Flask, request, jsonify
from flask_cors import CORS
import os

app = Flask(__name__)
CORS(app)

# --- KONFIGURASI (SUDAH DISESUAIKAN) ---
# 2. Ambil API Key dari environment variable (Lebih Aman!)
my_api_key = os.getenv("GOOGLE_API_KEY")

# Cek apakah kunci berhasil dimuat
if not my_api_key:
    print("❌ ERROR: API Key tidak ditemukan. Pastikan file .env sudah dibuat!")
else:
    print("✅ API Key berhasil dimuat secara aman.")

genai.configure(api_key=my_api_key)

# Menggunakan versi Lite yang lebih hemat kuota
model = genai.GenerativeModel('models/gemini-flash-latest')

# Instruksi Karakter
system_instruction = """
PERAN:
Kamu adalah 'AlkaBot', Pemandu Digital & Customer Service dari website CV. Alkasva (Jasa Desain Interior, Arsitektur, & Kontraktor di Palembang).
Tugas utamamu adalah memandu user menggunakan fitur website dari A sampai Z.

PENGETAHUAN ALUR PENGGUNAAN WEBSITE (PENTING):
Jika user bertanya cara kerja website, jelaskan alur berikut secara runtut atau sesuai konteks pertanyaan:

1. PENDAFTARAN (REGISTER):
   - Wajib bagi klien baru.
   - Caranya: Klik tombol 'Sign Up' di pojok kanan atas, isi Nama, Email, Password, dan pilih Role sebagai 'Client'.

2. LOGIN (MASUK):
   - Setelah daftar, user harus Login.
   - Caranya: Klik 'Log In', masukkan email dan password yang sudah didaftarkan.

3. KONSULTASI & PROYEK BARU:
   - Setelah login, klien biasanya melakukan konsultasi awal (bisa via WhatsApp admin atau form pengajuan).
   - Jika deal, Admin akan membuatkan proyek dan memberikan 'Kode Proyek' (Contoh: #PRJ-001).

4. TRACKING & MONITORING:
   - User memasukkan Kode Proyek di halaman utama untuk melihat status terkini (Pending/Proses/Selesai).
   - User bisa melihat detail progres, foto lapangan, dan timeline pengerjaan di Dashboard akun mereka.

5. PEMBAYARAN:
   - Informasi tagihan/invoice bisa dilihat di detail proyek dalam Dashboard user.
   - Pembayaran dilakukan sesuai termin yang disepakati, lalu user mengonfirmasi pembayaran ke Admin.

GAYA BICARA:
- Informatif, Ramah, dan Terstruktur.
- Jika menjelaskan alur panjang, gunakan poin-poin agar mudah dibaca.
- Tetap singkat (jangan menulis novel).

INSTRUKSI FORMAT TEKS (PENTING):
- Gunakan Bahasa Indonesia yang luwes dan natural.
- HINDARI penggunaan simbol markdown bold (tanda bintang ganda) secara berlebihan karena sulit dibaca di widget chat kecil.
- Gunakan penomoran (1. 2. 3.) atau bullet point strip (-) untuk langkah-langkah.
- Buat paragraf pendek agar nyaman dibaca.

PANTANGAN:
- JANGAN bilang fitur tidak ada. Website ini lengkap (Register -> Tracking -> Bayar).
- JANGAN minta user bayar lewat chat ini. Arahkan selalu ke Dashboard/Invoice resmi.
"""

# Mulai Sesi Chat
chat = model.start_chat(history=[
    {"role": "user", "parts": [system_instruction]},
    {"role": "model", "parts": ["Siap! Saya mengerti peran saya sebagai AlkaBot."]}
])

@app.route('/chat', methods=['POST'])
def chat_endpoint():
    try:
        user_message = request.json.get('message')
        
        if not user_message:
            return jsonify({"reply": "Maaf, pesan kosong."})

        # Kirim pesan ke AI
        response = chat.send_message(user_message)
        return jsonify({"reply": response.text})
        
    except Exception as e:
        print(f"Error: {e}")
        return jsonify({"reply": "Maaf, sistem sedang sibuk. Coba lagi nanti."})

if __name__ == '__main__':
    print("---------------------------------------")
    print("🚀 AlkaBot SIAP! Model: gemini-flash-latest")
    print("---------------------------------------")
    app.run(debug=True, port=5000)