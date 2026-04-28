#!/usr/bin/env python3
import os
import sys
import re
import subprocess

BASE_DIR = '/home/xavyera/Documents/update'

def run_syntax_check():
    """Check for PHP syntax errors using php -l in all files"""
    bugs = []
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.php'):
                file_path = os.path.join(root, file)
                try:
                    result = subprocess.run(['php', '-l', file_path], capture_output=True, text=True)
                    if result.returncode != 0:
                        line_match = re.search(r'on line (\d+)', result.stdout)
                        line = line_match.group(1) if line_match else "Unknown"
                        reason = result.stdout.strip()
                        bugs.append({
                            'file': os.path.relpath(file_path, BASE_DIR),
                            'line': line,
                            'reason': f"Syntax Error: {reason}",
                            'fix': "Perbaiki kesalahan sintaksis sesuai dengan pesan error PHP."
                        })
                except Exception as e:
                    pass
    return bugs

def check_csrf_vulnerability():
    """Check all Blade files for forms without CSRF token"""
    bugs = []
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.blade.php'):
                file_path = os.path.join(root, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    content = f.read()
                    
                    forms = re.finditer(r'<form[^>]*>', content, re.IGNORECASE)
                    for form in forms:
                        form_start = form.start()
                        next_form = content.find('<form', form_start + 1)
                        form_end = content.find('</form>', form_start)
                        
                        if form_end != -1 and (next_form == -1 or form_end < next_form):
                            form_content = content[form_start:form_end]
                        else:
                            form_content = content[form_start:form_start + 500]
                            
                        is_post = re.search(r'method=["\']post["\']', form.group(0), re.IGNORECASE)
                        
                        if is_post and '@csrf' not in form_content and 'csrf_field()' not in form_content:
                            line = content[:form_start].count('\n') + 1
                            bugs.append({
                                'file': os.path.relpath(file_path, BASE_DIR),
                                'line': line,
                                'reason': "Form dengan metode POST tidak memiliki token @csrf (Rentan CSRF).",
                                'fix': "Tambahkan direktif `@csrf` tepat di bawah tag `<form>`."
                            })
    return bugs

def check_sql_injection():
    """Check for potential SQL Injection in all files"""
    bugs = []
    raw_methods = ['DB::raw', 'whereRaw', 'selectRaw', 'orderByRaw', 'havingRaw']
    
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.php'):
                file_path = os.path.join(root, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    for line_no, line_content in enumerate(f, 1):
                        for method in raw_methods:
                            if method in line_content:
                                if re.search(r'\$[a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*', line_content) and not re.search(r'\[.*?\$', line_content):
                                    bugs.append({
                                        'file': os.path.relpath(file_path, BASE_DIR),
                                        'line': line_no,
                                        'reason': f"Potensi SQL Injection pada metode `{method}` karena menggunakan variabel langsung.",
                                        'fix': "Gunakan parameter binding (tanda tanya `?`) untuk memasukkan variabel dengan aman."
                                    })
    return bugs

def check_mass_assignment():
    """Check all PHP files for protected $guarded = [] which is dangerous"""
    bugs = []
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.php'):
                file_path = os.path.join(root, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    for line_no, line_content in enumerate(f, 1):
                        if 'protected $guarded = []' in line_content or 'protected $guarded = array()' in line_content:
                            bugs.append({
                                'file': os.path.relpath(file_path, BASE_DIR),
                                'line': line_no,
                                'reason': "Model menggunakan `$guarded = []` yang mengizinkan mass assignment pada semua kolom (Berbahaya).",
                                'fix': "Gunakan `$fillable` untuk mendefinisikan kolom yang aman diisi, atau spesifikasikan kolom yang dijaga."
                            })
    return bugs

def check_runtime_errors():
    """Check for potential runtime errors in all files"""
    bugs = []
    
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.php'):
                file_path = os.path.join(root, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    lines = f.readlines()
                    
                    for line_no, line_content in enumerate(lines, 1):
                        find_match = re.search(r'(\$[a-zA-Z_\x7f-\xff][a-zA-Z0-9_\x7f-\xff]*)\s*=\s*[A-Z][a-zA-Z0-9_]*::find\(', line_content)
                        if find_match:
                            var_name = find_match.group(1)
                            has_if = False
                            has_usage = False
                            usage_line = line_no
                            
                            for next_no in range(line_no, min(line_no + 6, len(lines))):
                                next_line = lines[next_no]
                                if f"if ({var_name})" in next_line or f"if ( ! {var_name})" in next_line or f"if (!{var_name})" in next_line:
                                    has_if = True
                                    break
                                if f"{var_name}->" in next_line:
                                    has_usage = True
                                    usage_line = next_no + 1
                                    break
                                    
                            if has_usage and not has_if:
                                bugs.append({
                                    'file': os.path.relpath(file_path, BASE_DIR),
                                    'line': line_no,
                                    'reason': f"Penggunaan `find()` pada variabel `{var_name}` berpotensi menyebabkan 'Error: Call to a member function on null' jika data tidak ditemukan.",
                                    'fix': f"Gunakan `findOrFail()` atau tambahkan pengecekan `if ({var_name})` sebelum mengakses properti/metode."
                                })
                                
                        if 'catch' in line_content and '{' in line_content:
                            if re.search(r'catch\s*\(.*?\)\s*\{\s*\}', line_content):
                                bugs.append({
                                    'file': os.path.relpath(file_path, BASE_DIR),
                                    'line': line_no,
                                    'reason': "Blok `catch` kosong. Ini menyembunyikan error (Exception) dan mempersulit debugging.",
                                    'fix': "Tambahkan penanganan error minimal seperti logging (`Log::error($e->getMessage())`)."
                                })
    return bugs

def check_connection_issues():
    """Check for connection related issues (Hardcoded DB creds, API timeouts, missing .env)"""
    bugs = []
    
    if not os.path.exists(os.path.join(BASE_DIR, '.env')):
        bugs.append({
            'file': '.env',
            'line': 0,
            'reason': "File konfigurasi lingkungan `.env` tidak ditemukan.",
            'fix': "Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasinya."
        })
        
    config_dir = os.path.join(BASE_DIR, 'config')
    if os.path.exists(config_dir):
        for file in os.listdir(config_dir):
            if file.endswith('.php'):
                file_path = os.path.join(config_dir, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    for line_no, line_content in enumerate(f, 1):
                        if 'password' in line_content.lower() and 'env(' not in line_content and '=>' in line_content:
                            if not line_content.strip().startswith('//') and not line_content.strip().startswith('*'):
                                bugs.append({
                                    'file': os.path.relpath(file_path, BASE_DIR),
                                    'line': line_no,
                                    'reason': "Kredensial/Password di-hardcode dalam file konfigurasi.",
                                    'fix': "Gunakan fungsi `env('KEY_NAME')` untuk mengambil nilai dari file `.env`."
                                })
                                
    for root, dirs, files in os.walk(BASE_DIR):
        if 'vendor' in root or 'node_modules' in root:
            continue
        for file in files:
            if file.endswith('.php'):
                file_path = os.path.join(root, file)
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    for line_no, line_content in enumerate(f, 1):
                        if 'Http::' in line_content and 'timeout(' not in line_content:
                            bugs.append({
                                'file': os.path.relpath(file_path, BASE_DIR),
                                'line': line_no,
                                'reason': "Pemanggilan API eksternal (`Http::`) tidak memiliki batas waktu (Timeout).",
                                'fix': "Tambahkan `->timeout(5)` untuk mencegah aplikasi hang jika API tidak merespon."
                            })
                            
    return bugs

def print_results(bugs):
    print("\n" + "=" * 60)
    print(f"HASIL SCANNING: Ditemukan {len(bugs)} Potensi Masalah".center(60))
    print("=" * 60 + "\n")
    
    for bug in bugs:
        print(f"Masalah ditemukan di file: \033[91m{bug['file']}\033[0m")
        print(f"Baris: \033[93m{bug['line']}\033[0m")
        print(f"Alasan: {bug['reason']}")
        print(f"Rekomendasi Perbaikan: \033[92m{bug['fix']}\033[0m")
        print("-" * 60)

def main():
    global BASE_DIR
    
    while True:
        print("\n" + "=" * 60)
        print("BUG HUNTER TOOL - MENU UTAMA".center(60))
        print("=" * 60)
        print("1. Scan Seluruh Proyek (Full Scan)")
        print("2. Scan Folder/Path Kustom")
        print("3. Scan Fitur Tertentu")
        print("4. Keluar")
        print("=" * 60)
        
        pilihan = input("Pilih Menu (1-4): ").strip()
        
        if pilihan == '1':
            BASE_DIR = '/home/xavyera/Documents/update'
            bugs = []
            print("\n[*] Memulai Full Scan...")
            bugs.extend(run_syntax_check())
            bugs.extend(check_csrf_vulnerability())
            bugs.extend(check_sql_injection())
            bugs.extend(check_mass_assignment())
            bugs.extend(check_runtime_errors())
            bugs.extend(check_connection_issues())
            print_results(bugs)
            
        elif pilihan == '2':
            path = input("\nMasukkan path/lokasi folder: ").strip()
            if not os.path.exists(path):
                print(f"\033[91m[ERROR] Path '{path}' tidak ditemukan!\033[0m")
                continue
            BASE_DIR = path
            bugs = []
            print(f"\n[*] Memulai Scan di {BASE_DIR}...")
            bugs.extend(run_syntax_check())
            bugs.extend(check_csrf_vulnerability())
            bugs.extend(check_sql_injection())
            bugs.extend(check_mass_assignment())
            bugs.extend(check_runtime_errors())
            bugs.extend(check_connection_issues())
            print_results(bugs)
            
        elif pilihan == '3':
            print("\n" + "-" * 60)
            print("PILIH FITUR SCANNING:".center(60))
            print("-" * 60)
            print("1. Cek Syntax Error")
            print("2. Cek Kerentanan CSRF")
            print("3. Cek SQL Injection")
            print("4. Cek Mass Assignment")
            print("5. Cek Runtime Error")
            print("6. Cek Masalah Koneksi")
            print("7. Kembali ke Menu Utama")
            print("-" * 60)
            
            sub_pilihan = input("Pilih Fitur (1-7): ").strip()
            bugs = []
            
            if sub_pilihan == '1':
                print("\n[*] Memeriksa Syntax Error...")
                bugs.extend(run_syntax_check())
            elif sub_pilihan == '2':
                print("\n[*] Memeriksa Kerentanan CSRF...")
                bugs.extend(check_csrf_vulnerability())
            elif sub_pilihan == '3':
                print("\n[*] Memeriksa SQL Injection...")
                bugs.extend(check_sql_injection())
            elif sub_pilihan == '4':
                print("\n[*] Memeriksa Mass Assignment...")
                bugs.extend(check_mass_assignment())
            elif sub_pilihan == '5':
                print("\n[*] Memeriksa Runtime Error...")
                bugs.extend(check_runtime_errors())
            elif sub_pilihan == '6':
                print("\n[*] Memeriksa Masalah Koneksi...")
                bugs.extend(check_connection_issues())
            elif sub_pilihan == '7':
                continue
            else:
                print("\033[91mPilihan tidak valid!\033[0m")
                continue
                
            print_results(bugs)
            
        elif pilihan == '4':
            print("\nTerima kasih telah menggunakan Bug Hunter. Sampai jumpa!")
            break
        else:
            print("\033[91mPilihan tidak valid!\033[0m")

if __name__ == '__main__':
    main()
