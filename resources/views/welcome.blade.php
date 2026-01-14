<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvoiceKu - Solusi Manajemen Invoice Modern untuk Bisnis Indonesia</title>
    <meta name="description" content="Platform invoice management terbaik untuk UKM dan perusahaan Indonesia. Generate invoice, kirim via WhatsApp, export Excel, dan kelola pembayaran dengan mudah.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        accent: {
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .feature-card:hover {
            transform: translateY(-8px);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pattern-dots {
            background-image: radial-gradient(circle, #e0e7ff 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.4;
        }
        .pattern-grid {
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .pattern-waves {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%236366f1' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.08);
            filter: blur(40px);
        }
        .decorative-square {
            position: absolute;
            background: rgba(139, 92, 246, 0.06);
            transform: rotate(45deg);
        }
        .decorative-line {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
            height: 1px;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-primary-600">InvoiceKu</span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-primary-600 transition-colors font-medium">Fitur</a>
                    <a href="#pricing" class="text-gray-600 hover:text-primary-600 transition-colors font-medium">Harga</a>
                    <a href="#testimonials" class="text-gray-600 hover:text-primary-600 transition-colors font-medium">Testimoni</a>
                    <a href="#faq" class="text-gray-600 hover:text-primary-600 transition-colors font-medium">FAQ</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/admin" class="text-gray-600 hover:text-primary-600 transition-colors font-medium">Login</a>
                    <a href="/admin" class="bg-primary-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-primary-700 hover:shadow-lg transition-all duration-300">
                        Mulai Gratis
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center overflow-hidden pt-16 pattern-grid">
        <!-- Background Pattern & Decorative Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="pattern-dots absolute inset-0"></div>
            <div class="decorative-circle w-96 h-96 -top-40 -right-40"></div>
            <div class="decorative-circle w-80 h-80 top-40 -left-40"></div>
            <div class="decorative-circle w-72 h-72 bottom-0 right-1/4"></div>
            <div class="decorative-square w-64 h-64 top-1/4 right-1/3 opacity-30"></div>
            <div class="decorative-square w-48 h-48 bottom-1/4 left-1/4 opacity-20"></div>
            <div class="decorative-line w-full top-1/3"></div>
            <div class="decorative-line w-full bottom-1/3"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center px-4 py-2 bg-primary-100 rounded-full text-primary-700 text-sm font-medium mb-6">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        #1 Invoice Management Indonesia
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                        Kelola Invoice <span class="text-primary-600">Lebih Mudah</span> & Profesional
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 max-w-xl mx-auto lg:mx-0">
                        Platform invoice management modern untuk bisnis Indonesia. Generate invoice, kirim via WhatsApp, export Excel, dan terima pembayaran dalam satu dashboard.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="/admin" class="inline-flex items-center justify-center bg-primary-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-primary-700 hover:shadow-xl transition-all duration-300 group">
                            Coba Gratis Sekarang
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center bg-white text-gray-700 px-8 py-4 rounded-full font-semibold text-lg border-2 border-gray-200 hover:border-primary-500 hover:text-primary-600 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Lihat Demo
                        </a>
                    </div>
                    <div class="mt-10 flex items-center justify-center lg:justify-start space-x-6">
                            <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full bg-rose-500 border-2 border-white flex items-center justify-center text-white text-sm font-semibold">A</div>
                            <div class="w-10 h-10 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-white text-sm font-semibold">B</div>
                            <div class="w-10 h-10 rounded-full bg-sky-500 border-2 border-white flex items-center justify-center text-white text-sm font-semibold">C</div>
                            <div class="w-10 h-10 rounded-full bg-amber-500 border-2 border-white flex items-center justify-center text-white text-sm font-semibold">D</div>
                        </div>
                        <div class="text-sm text-gray-600">
                            <span class="font-bold text-gray-800">1,000+</span> Bisnis Indonesia Percaya InvoiceKu
                        </div>
                    </div>
                </div>
                <div class="relative floating">
                    <div class="glass-card rounded-3xl shadow-2xl p-6 max-w-md mx-auto">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-sm font-medium text-gray-500">Invoice Preview</span>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Lunas</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-xl font-bold text-gray-800">INV-2026-001</p>
                                    <p class="text-sm text-gray-500">PT Maju Bersama</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-primary-600">Rp 15.500.000</p>
                                    <p class="text-sm text-gray-500">11 Jan 2026</p>
                                </div>
                            </div>
                            <div class="border-t border-gray-100 pt-4">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Jasa Konsultasi IT</span>
                                        <span class="font-medium">Rp 10.000.000</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Maintenance Server</span>
                                        <span class="font-medium">Rp 4.000.000</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">PPN 11%</span>
                                        <span class="font-medium">Rp 1.540.000</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2 pt-4">
                                <button class="flex-1 bg-green-500 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                    WhatsApp
                                </button>
                                <button class="flex-1 bg-primary-500 text-white py-2 rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Download PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Fitur Lengkap</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-3 mb-4">Semua yang Anda Butuhkan untuk Mengelola Invoice</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Fitur lengkap untuk mempermudah pengelolaan invoice bisnis Anda, dari pembuatan hingga pelacakan pembayaran.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-primary-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Generate Invoice Otomatis</h3>
                    <p class="text-gray-600">Buat invoice profesional dalam hitungan detik dengan template yang sudah disesuaikan format Indonesia termasuk PPN.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-emerald-500 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Kirim via WhatsApp</h3>
                    <p class="text-gray-600">Kirim tagihan langsung ke pelanggan melalui WhatsApp dengan satu klik. Pesan otomatis terformat rapi.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-amber-500 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Export & Import Excel</h3>
                    <p class="text-gray-600">Export data invoice dan pelanggan ke Excel untuk analisis. Import data pelanggan dari spreadsheet dengan mudah.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-rose-500 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Multi Metode Pembayaran</h3>
                    <p class="text-gray-600">Kelola berbagai metode pembayaran: transfer bank, e-wallet, kartu kredit, dan tunai dalam satu tempat.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-sky-500 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Dashboard Analytics</h3>
                    <p class="text-gray-600">Pantau pendapatan, invoice pending, dan jatuh tempo melalui dashboard visual yang informatif.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="w-14 h-14 bg-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Profil Perusahaan</h3>
                    <p class="text-gray-600">Kustomisasi data perusahaan lengkap dengan logo, NPWP, dan informasi rekening untuk invoice profesional.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-primary-600 relative overflow-hidden pattern-waves">
        <div class="absolute inset-0">
            <div class="decorative-circle w-96 h-96 -top-20 -left-20 opacity-20"></div>
            <div class="decorative-circle w-80 h-80 -bottom-20 -right-20 opacity-20"></div>
            <div class="decorative-square w-64 h-64 top-1/2 left-1/4 opacity-10"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-bold text-white mb-2">1,000+</div>
                    <div class="text-white/80">Bisnis Aktif</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-bold text-white mb-2">50K+</div>
                    <div class="text-white/80">Invoice Dibuat</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-bold text-white mb-2">Rp 10M+</div>
                    <div class="text-white/80">Transaksi Diproses</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl sm:text-5xl font-bold text-white mb-2">99.9%</div>
                    <div class="text-white/80">Uptime</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Harga</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-3 mb-4">Pilih Paket yang Sesuai Kebutuhan Anda</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Mulai gratis, upgrade kapan saja sesuai pertumbuhan bisnis Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Free Plan -->
                <div class="bg-white rounded-3xl p-8 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                    <div class="text-center mb-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Starter</h3>
                        <div class="text-4xl font-bold text-gray-800">Gratis</div>
                        <p class="text-gray-500 mt-2">Untuk memulai</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            50 Invoice/bulan
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            100 Pelanggan
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Export PDF
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            WhatsApp Integration
                        </li>
                    </ul>
                    <a href="/admin" class="block w-full text-center py-3 border-2 border-gray-200 rounded-full font-semibold text-gray-700 hover:border-primary-500 hover:text-primary-600 transition-colors">
                        Mulai Gratis
                    </a>
                </div>

                <!-- Pro Plan -->
                <div class="bg-primary-600 rounded-3xl p-8 text-white transform scale-105 shadow-2xl relative pattern-waves">
                    <div class="absolute inset-0 pattern-dots opacity-20"></div>
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 z-10">
                        <span class="bg-amber-500 text-white text-xs font-bold px-4 py-1 rounded-full">POPULER</span>
                    </div>
                    <div class="text-center mb-8 relative z-10">
                        <h3 class="text-xl font-bold mb-2">Professional</h3>
                        <div class="text-4xl font-bold">Rp 199K</div>
                        <p class="text-white/80 mt-2">per bulan</p>
                    </div>
                    <ul class="space-y-4 mb-8 relative z-10">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-300 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Invoice Unlimited
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-300 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Pelanggan Unlimited
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-300 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Export Excel & PDF
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-300 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Custom Branding
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-300 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Priority Support
                        </li>
                    </ul>
                    <a href="/admin" class="block w-full text-center py-3 bg-white text-primary-600 rounded-full font-semibold hover:bg-gray-100 transition-colors relative z-10">
                        Mulai Sekarang
                    </a>
                </div>

                <!-- Enterprise Plan -->
                <div class="bg-white rounded-3xl p-8 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                    <div class="text-center mb-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Enterprise</h3>
                        <div class="text-4xl font-bold text-gray-800">Custom</div>
                        <p class="text-gray-500 mt-2">Untuk tim besar</p>
                    </div>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Semua fitur Pro
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Multi User
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            API Access
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            Dedicated Support
                        </li>
                        <li class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            SLA 99.99%
                        </li>
                    </ul>
                    <a href="mailto:sales@invoiceku.id" class="block w-full text-center py-3 border-2 border-gray-200 rounded-full font-semibold text-gray-700 hover:border-primary-500 hover:text-primary-600 transition-colors">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Testimoni</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-3 mb-4">Dipercaya Ribuan Bisnis Indonesia</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Lihat apa kata pelanggan kami tentang InvoiceKu.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-400 flex">
                            @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"InvoiceKu sangat membantu bisnis saya. Sekarang saya bisa buat invoice dalam hitungan detik dan langsung kirim ke pelanggan via WhatsApp. Sangat praktis!"</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-rose-500 rounded-full flex items-center justify-center text-white font-bold">A</div>
                        <div class="ml-4">
                            <div class="font-semibold text-gray-800">Andi Pratama</div>
                            <div class="text-sm text-gray-500">CEO, PT Maju Jaya</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-400 flex">
                            @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"Dashboard analytics-nya sangat membantu saya memantau cash flow. Fitur export Excel juga sangat berguna untuk laporan keuangan bulanan."</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-emerald-500 rounded-full flex items-center justify-center text-white font-bold">S</div>
                        <div class="ml-4">
                            <div class="font-semibold text-gray-800">Siti Rahayu</div>
                            <div class="text-sm text-gray-500">Finance Manager, CV Berkah</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100">
                    <div class="flex items-center mb-4">
                        <div class="text-amber-400 flex">
                            @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">"Sudah 2 tahun pakai InvoiceKu dan tidak pernah kecewa. Template invoice-nya profesional dan pelanggan saya selalu memuji tampilannya."</p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-sky-500 rounded-full flex items-center justify-center text-white font-bold">B</div>
                        <div class="ml-4">
                            <div class="font-semibold text-gray-800">Budi Santoso</div>
                            <div class="text-sm text-gray-500">Owner, Toko Elektronik BSM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-24 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">FAQ</span>
                <h2 class="text-3xl sm:text-4xl font-bold mt-3 mb-4">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="space-y-4">
                <details class="bg-white rounded-2xl p-6 group" open>
                    <summary class="flex justify-between items-center cursor-pointer list-none font-semibold text-gray-800">
                        Apakah InvoiceKu gratis?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="mt-4 text-gray-600">Ya! Kami menyediakan paket Starter yang sepenuhnya gratis dengan fitur dasar seperti 50 invoice per bulan, 100 pelanggan, export PDF, dan integrasi WhatsApp.</p>
                </details>

                <details class="bg-white rounded-2xl p-6 group">
                    <summary class="flex justify-between items-center cursor-pointer list-none font-semibold text-gray-800">
                        Apakah data saya aman?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="mt-4 text-gray-600">Keamanan data adalah prioritas kami. Semua data dienkripsi menggunakan SSL dan disimpan di server yang aman dengan backup berkala.</p>
                </details>

                <details class="bg-white rounded-2xl p-6 group">
                    <summary class="flex justify-between items-center cursor-pointer list-none font-semibold text-gray-800">
                        Bagaimana cara kirim invoice via WhatsApp?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="mt-4 text-gray-600">Sangat mudah! Cukup klik tombol "Kirim via WhatsApp" pada invoice, dan pesan akan otomatis terformat dengan detail invoice lengkap siap dikirim ke pelanggan Anda.</p>
                </details>

                <details class="bg-white rounded-2xl p-6 group">
                    <summary class="flex justify-between items-center cursor-pointer list-none font-semibold text-gray-800">
                        Apakah mendukung format pajak Indonesia?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="mt-4 text-gray-600">Ya! InvoiceKu sudah disesuaikan dengan standar Indonesia termasuk format NPWP, PPN 11%, dan format mata uang Rupiah.</p>
                </details>

                <details class="bg-white rounded-2xl p-6 group">
                    <summary class="flex justify-between items-center cursor-pointer list-none font-semibold text-gray-800">
                        Bisa export data ke Excel?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="mt-4 text-gray-600">Tentu saja! Anda bisa export data invoice dan pelanggan ke format Excel (.xlsx) kapan saja untuk keperluan laporan atau analisis.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-primary-600 relative overflow-hidden pattern-waves">
        <div class="absolute inset-0">
            <div class="pattern-dots absolute inset-0 opacity-30"></div>
            <div class="decorative-circle w-96 h-96 -top-40 -right-40 opacity-20"></div>
            <div class="decorative-circle w-80 h-80 -bottom-40 -left-40 opacity-20"></div>
            <div class="decorative-square w-64 h-64 top-1/2 left-1/3 opacity-10"></div>
            <div class="decorative-square w-48 h-48 bottom-1/4 right-1/4 opacity-10"></div>
            <div class="decorative-line w-full top-1/3"></div>
            <div class="decorative-line w-full bottom-1/3"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">Siap Kelola Invoice Lebih Profesional?</h2>
            <p class="text-xl text-white/80 mb-10 max-w-2xl mx-auto">Bergabung dengan ribuan bisnis Indonesia yang sudah menggunakan InvoiceKu untuk mengelola invoice mereka.</p>
            <a href="/admin" class="inline-flex items-center justify-center bg-white text-primary-600 px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                Mulai Gratis Sekarang
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
            <p class="text-white/60 mt-6 text-sm">Tidak perlu kartu kredit. Setup dalam 2 menit.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">InvoiceKu</span>
                    </div>
                    <p class="text-sm">Platform invoice management terbaik untuk bisnis Indonesia.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Produk</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-white transition-colors">Fitur</a></li>
                        <li><a href="#pricing" class="hover:text-white transition-colors">Harga</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">API</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Integrasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Keamanan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm">&copy; 2026 InvoiceKu. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.982 8.378 19 12c-.018 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/></svg>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
