"""
Auto-Capture CCTV HikCentral Professional to Laravel CCTV Monitoring PTBA
Menggunakan Python Selenium
"""

import time
import base64
import requests
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from webdriver_manager.chrome import ChromeDriverManager

LARAVEL_API = "http://127.0.0.1:8000/api/cctv/upload-snapshot"
HIKCENTRAL_URL = "https://103.149.191.223/#/portal"

def send_to_laravel(camera_name, image_base64):
    try:
        payload = {
            "camera_name": camera_name,
            "image_base64": image_base64
        }
        res = requests.post(LARAVEL_API, json=payload, timeout=5)
        data = res.json()
        if data.get("success"):
            print(f" [OK] Snapshot '{camera_name}' tersimpan di Laravel!")
        else:
            print(f" [INFO] {data.get('message')}")
    except Exception as e:
        print(f" [ERROR] Gagal kirim ke Laravel: {e}")

def main():
    print("=" * 60)
    print(" HIKCENTRAL AUTO-CAPTURE TO LARAVEL CCTV MONITORING")
    print("=" * 60)

    options = Options()
    # Izinkan sertifikat SSL self-signed
    options.add_argument("--ignore-certificate-errors")
    options.add_argument("--allow-running-insecure-content")
    options.add_argument("--start-maximized")

    print("[1/3] Menjalankan Chrome Driver...")
    service = Service(ChromeDriverManager().install())
    driver = webdriver.Chrome(service=service, options=options)

    try:
        print(f"[2/3] Membuka HikCentral di {HIKCENTRAL_URL} ...")
        driver.get(HIKCENTRAL_URL)

        print("\n" + "=" * 60)
        print(" SILAKAN LOGIN DI JENDELA CHROME:")
        print(" 1. Masukkan Username & Password jika diminta")
        print(" 2. Masuk ke menu 'Video' -> 'Video Security'")
        print(" 3. Setelah tampilan kamera muncul, kembali ke terminal ini")
        print("    lalu tekan ENTER untuk memulai auto-capture!")
        print("=" * 60 + "\n")
        
        input("Tekan [ENTER] di sini setelah Anda membuka halaman Video Security...")

        print("[3/3] Memulai proses Auto Capture...")
        
        # Eksekusi JS helper di browser untuk auto click dan capture
        with open("public/hikcentral_autocapture.js", "r", encoding="utf-8") as f:
            js_code = f.read()

        driver.execute_script(js_code)

        print("\n [INFO] Bot sedang berjalan di Chrome...")
        print(" Silakan amati browser, bot akan berpindah kamera dan mengambil snapshot.")
        print(" Tunggu sampai proses selesai...")

        # Monitor status selama 2 menit atau sampai selesai
        time.sleep(30)

    except Exception as err:
        print(f"[ERROR] Terjadi kesalahan: {err}")
    finally:
        print("\nSelesai! Anda dapat menutup browser atau melihat hasilnya di web Laravel.")

if __name__ == "__main__":
    main()
