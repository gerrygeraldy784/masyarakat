<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #3730a3;
            --secondary-color: #f1f5f9;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border-color: #e2e8f0;
            --shadow-light: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-dark);
            padding: 20px 0;
        }

        /* Background Animation */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundMove 20s ease-in-out infinite;
        }

        @keyframes backgroundMove {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 0.8; }
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--shadow-heavy);
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255, 255, 255, 0.05) 10px,
                rgba(255, 255, 255, 0.05) 20px
            );
            animation: headerPattern 20s linear infinite;
        }

        @keyframes headerPattern {
            0% { transform: translateX(-50px); }
            100% { transform: translateX(50px); }
        }

        .form-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .form-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .form-body {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 35px;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 1.1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            position: relative;
            animation: fadeIn 0.6s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }
        .form-group:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .input-group {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            transform: translateY(-2px);
        }

        .form-control:hover {
            border-color: var(--primary-color);
        }

        /* Input with icons */
        .input-with-icon {
            position: relative;
        }

        .input-with-icon .form-control {
            padding-left: 45px;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1rem;
            z-index: 1;
        }

        .form-control:focus + i {
            color: var(--primary-color);
        }

        /* Select styling */
        select.form-control {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            appearance: none;
        }

        /* Full width inputs */
        .full-width {
            grid-column: 1 / -1;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        .btn {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            color: white;
            box-shadow: var(--shadow-medium);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
            box-shadow: var(--shadow-medium);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.3);
            color: white;
        }

        /* Loading state */
        .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .form-body {
                padding: 25px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Validation styles */
        .form-control.is-invalid {
            border-color: var(--danger-color);
        }

        .form-control.is-valid {
            border-color: var(--success-color);
        }

        /* Tooltip */
        .tooltip-hint {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            cursor: help;
        }

        /* Smooth focus transition */
        .form-group:focus-within .form-label {
            color: var(--primary-color);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1 class="form-title">
                <i class="fas fa-user-plus"></i>
                Tambah Data Warga
            </h1>
            <p class="form-subtitle">Lengkapi informasi data warga dengan benar</p>
        </div>
        
        <div class="form-body">
            <form method="POST" id="wargaForm">
                
                <!-- Identitas Personal -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-id-card"></i>
                        Identitas Personal
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="NIK">NIK</label>
                            <div class="input-with-icon">
                                <input type="text" id="NIK" name="NIK" class="form-control" placeholder="Masukkan NIK" required maxlength="16">
                                <i class="fas fa-id-badge"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Nama">Nama Lengkap</label>
                            <div class="input-with-icon">
                                <input type="text" id="Nama" name="Nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="Jenis_Kelamin">Jenis Kelamin</label>
                            <select id="Jenis_Kelamin" name="Jenis_Kelamin" class="form-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Usia">Usia</label>
                            <div class="input-with-icon">
                                <input type="number" id="Usia" name="Usia" class="form-control" placeholder="Masukkan Usia" min="0" max="150">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="Agama">Agama</label>
                            <div class="input-with-icon">
                                <input type="text" id="Agama" name="Agama" class="form-control" placeholder="Masukkan Agama">
                                <i class="fas fa-pray"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Status_Perkawinan">Status Perkawinan</label>
                            <select id="Status_Perkawinan" name="Status_Perkawinan" class="form-control">
                                <option value="">Pilih Status</option>
                                <option value="belum kawin">Belum Kawin</option>
                                <option value="kawin">Kawin</option>
                                <option value="cerai hidup">Cerai Hidup</option>
                                <option value="cerai mati">Cerai Mati</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        Alamat Tempat Tinggal
                    </h3>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="Alamat">Alamat Lengkap</label>
                        <div class="input-with-icon">
                            <input type="text" id="Alamat" name="Alamat" class="form-control" placeholder="Jalan, RT/RW, No. Rumah">
                            <i class="fas fa-home"></i>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="Kelurahan">Kelurahan</label>
                            <div class="input-with-icon">
                                <input type="text" id="Kelurahan" name="Kelurahan" class="form-control" placeholder="Masukkan Kelurahan">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Kecamatan">Kecamatan</label>
                            <div class="input-with-icon">
                                <input type="text" id="Kecamatan" name="Kecamatan" class="form-control" placeholder="Masukkan Kecamatan">
                                <i class="fas fa-city"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="Kabupaten_Kota">Kabupaten/Kota</label>
                            <div class="input-with-icon">
                                <input type="text" id="Kabupaten_Kota" name="Kabupaten_Kota" class="form-control" placeholder="Masukkan Kabupaten/Kota">
                                <i class="fas fa-globe-asia"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Nomor_KK">Nomor KK</label>
                            <div class="input-with-icon">
                                <input type="text" id="Nomor_KK" name="Nomor_KK" class="form-control" placeholder="Kosongkan untuk auto-generate" maxlength="16">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pendidikan & Pekerjaan -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-graduation-cap"></i>
                        Pendidikan & Pekerjaan
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="Pendidikan">Pendidikan Terakhir</label>
                            <div class="input-with-icon">
                                <input type="text" id="Pendidikan" name="Pendidikan" class="form-control" placeholder="SD, SMP, SMA, S1, dll">
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="Pekerjaan">Pekerjaan</label>
                            <div class="input-with-icon">
                                <input type="text" id="Pekerjaan" name="Pekerjaan" class="form-control" placeholder="Masukkan Pekerjaan">
                                <i class="fas fa-briefcase"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan Data
                    </button>
                    <a href="admin.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('wargaForm');
            const submitBtn = document.getElementById('submitBtn');

            // NIK validation
            const nikInput = document.getElementById('NIK');
            nikInput.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '');
                if (this.value.length === 16) {
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                }
            });

            // Form submission with loading
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="loading"></span> Menyimpan...';
            });

            // Auto-capitalize nama
            const namaInput = document.getElementById('Nama');
            namaInput.addEventListener('input', function() {
                this.value = this.value.replace(/\b\w/g, function(txt) {
                    return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                });
            });

            // Phone number formatting (if needed)
            const phoneInputs = document.querySelectorAll('input[type="tel"]');
            phoneInputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '');
                });
            });
        });
    </script>
</body>
</html>