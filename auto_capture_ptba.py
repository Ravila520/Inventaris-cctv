"""
=============================================================================
PTBA AUTO-CAPTURE BOT (24 KAMERA THERMAL & PTZ) - HIKCENTRAL TO LARAVEL
=============================================================================
Menggunakan Python Selenium untuk otomatis membuka seluruh 24 kamera di
HikCentral, mengambil foto asli berkualitas tinggi, dan mengirimkannya
langsung ke Laporan Preventive Maintenance di Laravel.
=============================================================================
"""

import os
import sys
import time
import base64
import requests
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from webdriver_manager.chrome import ChromeDriverManager

LARAVEL_API = "http://127.0.0.1:8000/api/cctv/upload-snapshot"
REPORT_URL  = "http://127.0.0.1:8000/reports/print"
HIKCENTRAL_URL = "https://103.149.191.223/#/portal"
PROJECT_DIR = os.path.dirname(os.path.abspath(__file__))
DOWNLOAD_DIR = os.path.join(PROJECT_DIR, "public", "images", "cameras", "captures")
os.makedirs(DOWNLOAD_DIR, exist_ok=True)

TARGET_CAMERAS = [
    {"name": "Dump Hopper 3",               "search": "Dump Hopper 3"},
    {"name": "Stockpile 3 BANKO [1]",       "search": "Stockpile 3 BANKO"},
    {"name": "Stockpile 3 BANKO [2]",       "search": "Stockpile 3 BANKO"},
    {"name": "Dump Hopper 4",               "search": "Dump Hopper 4"},
    {"name": "Stockpile LS DH4",            "search": "Stockpile LS DH4"},
    {"name": "Stockpile LS DH4 [Thermal]",   "search": "Stockpile LS DH4"},
    {"name": "Gudang Handak TAL",           "search": "Gudang Handak"},
    {"name": "Gudang Handak TAL Thermal [1]","search": "Gudang Handak"},
    {"name": "Gudang Handak TAL Thermal [2]","search": "Gudang Handak"},
    {"name": "MCC TAL 1",                   "search": "MCC TAL"},
    {"name": "MCC TAL 1 Thermal 1",         "search": "MCC TAL"},
    {"name": "MCC TAL 1 Thermal 2",         "search": "MCC TAL"},
    {"name": "MCC TAL 2",                   "search": "MCC TAL"},
    {"name": "MCC TAL 2 Thermal 1",         "search": "MCC TAL"},
    {"name": "MCC TAL 2 Thermal 2",         "search": "MCC TAL"},
    {"name": "Stockpile 4 BANKO 1",         "search": "Stockpile 4 BANKO"},
    {"name": "Stockpile 4 BANKO Thermal 1", "search": "Stockpile 4 BANKO"},
    {"name": "Stockpile 4 BANKO Thermal 2", "search": "Stockpile 4 BANKO"},
    {"name": "Stockpile 1 TAL",             "search": "Stockpile 1 TAL"},
    {"name": "Stockpile TLS 1 Thermal",     "search": "Stockpile TLS 1"},
    {"name": "Stockpile TLS 1 BW",          "search": "Stockpile TLS 1"},
    {"name": "Stockpile 2 TAL [1]",         "search": "Stockpile 2 TAL"},
    {"name": "Stockpile 2 TAL Thermal [1]", "search": "Stockpile 2 TAL"},
    {"name": "Stockpile 2 TAL Thermal [2]", "search": "Stockpile 2 TAL"},
]

def print_banner():
    print("\n" + "=" * 65)
    print("   PTBA AUTO-CAPTURE BOT (24 KAMERA THERMAL & PTZ)")
    print("   HikCentral Professional -> Laporan Preventive Maintenance")
    print("=" * 65 + "\n")

def send_image_to_laravel(camera_name, base64_data):
    try:
        res = requests.post(LARAVEL_API, json={
            "camera_name": camera_name,
            "image_base64": base64_data
        }, timeout=8)
        data = res.json()
        return data.get("success", False)
    except Exception as e:
        print(f"    [!] Error kirim ke Laravel: {e}")
        return False

def main():
    print_banner()

    options = Options()
    options.add_argument("--ignore-certificate-errors")
    options.add_argument("--allow-running-insecure-content")
    options.add_argument("--start-maximized")

    # Matikan prompt download agar file langsung tersimpan tanpa popup "Save As"
    prefs = {
        "download.default_directory": DOWNLOAD_DIR,
        "download.prompt_for_download": False,
        "download.directory_upgrade": True,
        "safebrowsing.enabled": True
    }
    options.add_experimental_option("prefs", prefs)

    print("[1/3] Menyiapkan Chrome Browser...")
    try:
        service = Service(ChromeDriverManager().install())
        driver = webdriver.Chrome(service=service, options=options)
    except Exception as e:
        print(f"Error start ChromeDriver: {e}")
        driver = webdriver.Chrome(options=options)

    try:
        print(f"[2/3] Membuka HikCentral di {HIKCENTRAL_URL} ...")
        driver.get(HIKCENTRAL_URL)

        print("\n" + "-" * 60)
        print("  INSTRUKSI LOGIN:")
        print("  1. Masukkan Username & Password di browser jika diminta.")
        print("  2. Masuk ke menu 'Video' -> 'Video Security'.")
        print("  3. Setelah tampilan kamera muncul di browser:")
        print("     KEMBALI KE SINI DAN TEKAN [ENTER] UNTUK MEMULAI!")
        print("-" * 60 + "\n")

        input("Tekan [ENTER] setelah halaman Video Security terbuka...")

        print("\n[3/3] Memulai proses Auto Capture 24 Kamera...\n")
        success_count = 0

        for idx, cam in enumerate(TARGET_CAMERAS, 1):
            cam_name = cam["name"]
            search_term = cam["search"]
            print(f"[{idx}/{len(TARGET_CAMERAS)}] Membuka '{cam_name}' (cari: '{search_term}')...")

            try:
                # 1. Cari input search di panel kiri
                search_inputs = driver.find_elements(By.CSS_SELECTOR, "input[placeholder*='Search' i], input[placeholder*='Cari' i], .search-input input")
                if search_inputs:
                    inp = search_inputs[0]
                    inp.click()
                    inp.send_keys(Keys.CONTROL + "a")
                    inp.send_keys(Keys.BACKSPACE)
                    inp.send_keys(search_term)
                    inp.send_keys(Keys.RETURN)
                    time.sleep(1.0)

                # 2. Klik item kamera di tree
                # Expand all folders jika ada
                expand_icons = driver.find_elements(By.CSS_SELECTOR, ".el-tree-node__expand-icon:not(.expanded):not(.is-leaf)")
                for exp in expand_icons[:3]:
                    try:
                        exp.click()
                    except:
                        pass

                # Cari teks kamera di daftar tree
                tree_nodes = driver.find_elements(By.XPATH, f"//*[contains(translate(text(), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), '{search_term.lower()}')]")
                clicked = False
                for node in reversed(tree_nodes):
                    try:
                        if node.is_displayed():
                            driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", node)
                            webdriver.ActionChains(driver).double_click(node).perform()
                            clicked = True
                            break
                    except:
                        pass

                # 3. Tunggu video streaming (3 detik)
                time.sleep(3.0)

                # 4. Ambil snapshot: coba klik tombol native capture
                capture_clicked = False
                capture_btns = driver.find_elements(By.CSS_SELECTOR, ".icomoon-toolbar_capture, [title*='Capture' i], [title*='Snapshot' i]")
                for btn in capture_btns:
                    try:
                        if btn.is_displayed():
                            btn.click()
                            capture_clicked = True
                            time.sleep(1.0)
                            break
                    except:
                        pass

                # 5. Ambil foto langsung dari elemen player
                b64_img = None
                players = driver.find_elements(By.CSS_SELECTOR, ".video-window, .player-container, #play_window, canvas, video")
                for p in players:
                    try:
                        if p.is_displayed() and p.size['width'] > 200:
                            png_bytes = p.screenshot_as_png
                            if png_bytes and len(png_bytes) > 10000:
                                b64_img = base64.b64encode(png_bytes).decode('utf-8')
                                break
                    except:
                        pass

                # 6. Kirim ke Laravel
                if b64_img:
                    ok = send_image_to_laravel(cam_name, b64_img)
                    if ok:
                        success_count += 1
                        print(f"    [OK] Foto '{cam_name}' berhasil disimpan ke Laporan PM!")
                    else:
                        print(f"    [?] Gagal kirim foto '{cam_name}' ke Laravel")
                else:
                    print(f"    [!] Tidak dapat mengambil frame '{cam_name}'")

            except Exception as cam_err:
                print(f"    [!] Error pada '{cam_name}': {cam_err}")

        # Jalankan sinkronisasi cadangan di Laravel
        try:
            requests.post("http://127.0.0.1:8000/cctv/sync-downloads", timeout=5)
        except:
            pass

        print("\n" + "=" * 65)
        print(f"  🎉 SELESAI! {success_count} dari {len(TARGET_CAMERAS)} kamera berhasil di-capture!")
        print("  Membuka Laporan Preventive Maintenance...")
        print("=" * 65 + "\n")

        # Buka laporan di browser
        driver.get(REPORT_URL)
        input("Tekan [ENTER] untuk menutup browser setelah selesai melihat laporan...")

    except Exception as err:
        print(f"\n[ERROR] Terjadi kesalahan: {err}")
    finally:
        driver.quit()

if __name__ == "__main__":
    main()

