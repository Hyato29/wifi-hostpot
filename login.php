<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title id="title">Login Hotspot</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="icon" href="img/favicon.png" />

    <style>
        /* Menambahkan font yang lebih menarik seperti Poppins */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center p-4">
        
        <div class="w-full max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 bg-white rounded-2xl shadow-lg overflow-hidden">
            
            <div class="p-8 md:p-12">
                <div class="flex justify-center mb-6">
                    <img src="img/logo.png" alt="Desa Digital" class="w-48 h-auto" />
                </div>

                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Selamat Datang!</h1>
                    <p class="text-gray-600 mt-1">Silakan masukkan kode <b>Voucher</b> Anda.</p>
                </div>

                $(if chap-id)
                <form name="sendin" action="$(link-login-only)" method="post" style="display:none;">
                    <input type="hidden" name="username" />
                    <input type="hidden" name="password" />
                    <input type="hidden" name="dst" value="$(link-orig)" />
                    <input type="hidden" name="popup" value="true" />
                </form>
                <script src="/md5.js"></script>
                <script>
                    function doLogin() {
                        document.sendin.username.value = document.login.username.value;
                        document.sendin.password.value = hexMD5('$(chap-id)' + document.login.password.value + '$(chap-challenge)');
                        document.sendin.submit();
                        return false;
                    }
                </script>
                $(endif)

                <form name="login" action="$(link-login-only)" method="post" $(if chap-id) onSubmit="return doLogin()" $(endif)>
                    <input type="hidden" name="dst" value="$(link-orig)" />
                    <input type="hidden" name="popup" value="true" />
                    
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        $(if trial == 'yes')
                            <button type="button" id="btnvcr" class="w-full py-2 px-3 text-sm font-semibold rounded-lg transition-all">VOUCHER</button>
                            <button type="button" id="btnmem" class="w-full py-2 px-3 text-sm font-semibold rounded-lg transition-all">MEMBER</button>
                            <a href="$(link-login-only)?dst=$(link-orig-esc)&amp;username=T-$(mac-esc)" class="w-full text-center py-2 px-3 text-sm font-semibold rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-100 transition-all">GRATIS</a>
                        $(elif trial == 'no')
                            <button type="button" id="btnvcr" class="col-span-1 w-full py-2 px-3 text-sm font-semibold rounded-lg transition-all">VOUCHER</button>
                            <button type="button" id="btnmem" class="col-span-2 w-full py-2 px-3 text-sm font-semibold rounded-lg transition-all">MEMBER</button>
                        $(endif)
                    </div>

                    <div>
                        <input class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition" name="username" type="text" value="$(username)" placeholder="Masukkan kode voucher" />
                        <input class="hidden w-full px-4 py-3 mt-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition" name="password" type="password" placeholder="Password" />
                    </div>

                    <div class="mt-6 space-y-3">
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition-all duration-300">LOGIN</button>
                        <a href="beli.php" class="block w-full text-center bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition-all duration-300">BELI VOUCHER</a>
                    </div>
                </form>

                 $(if error)
                <div class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 text-center text-sm rounded-lg">$(error)</div>
                $(endif)

                <hr class="my-6">
                
                <div class="text-center text-gray-500 text-sm">
                    <p class="mb-2">Butuh bantuan? Hubungi kami:</p>
                    <div class="flex justify-center items-center space-x-4 mb-4">
                        <a href="tel:087777450002" class="hover:opacity-75"><img src="img/phone.png" alt="Telepon" class="w-24 h-auto" /></a>
                        <a href="https://wa.me/+6287777450002" class="hover:opacity-75"><img src="img/wa.png" alt="WhatsApp" class="w-24 h-auto" /></a>
                    </div>
                    <p class="text-xs">&copy; 2025 PT DASA MEDIA SOLUSINDO - Support By DASANET</p>
                </div>
            </div>

            <div class="hidden md:block relative">
                
                <img src="img/slider-1.jpg" alt="WiFi Service" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent p-8 flex flex-col justify-end">
                    <h2 class="text-white text-3xl font-bold">Koneksi Cepat & Stabil</h2>
                    <p class="text-white/80 mt-2">Nikmati pengalaman internet tanpa batas untuk semua kebutuhan Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fokus ke input username saat halaman dimuat
            const usernameInput = document.login.username;
            const passwordInput = document.login.password;
            const btnVoucher = document.getElementById('btnvcr');
            const btnMember = document.getElementById('btnmem');

            if (usernameInput) {
                usernameInput.focus();
            }

            // Atur judul halaman
            document.getElementById('title').innerHTML = window.location.hostname + " > Login";
            
            // Definisikan kelas untuk state tombol
            const activeClasses = ['border-2', 'border-blue-500', 'text-blue-600', 'bg-blue-50'];
            const inactiveClasses = ['border', 'border-gray-300', 'text-gray-500', 'bg-white', 'hover:bg-gray-50'];

            function applyClasses(element, classesToAdd) {
                element.classList.remove(...activeClasses, ...inactiveClasses);
                element.classList.add(...classesToAdd);
            }

            function setVoucherMode() {
                usernameInput.placeholder = "Masukkan kode voucher";
                passwordInput.type = "hidden";
                passwordInput.value = ""; 
                usernameInput.onkeyup = () => { passwordInput.value = usernameInput.value; };
                usernameInput.onkeyup(); // Panggil sekali untuk sinkronisasi awal
                
                applyClasses(btnVoucher, activeClasses);
                if (btnMember) applyClasses(btnMember, inactiveClasses);
                usernameInput.focus();
            }

            function setMemberMode() {
                usernameInput.placeholder = "Username";
                passwordInput.type = "password";
                passwordInput.classList.remove('hidden');
                passwordInput.value = "";
                usernameInput.onkeyup = null; // Hapus auto-fill password

                applyClasses(btnMember, activeClasses);
                if (btnVoucher) applyClasses(btnVoucher, inactiveClasses);
                usernameInput.focus();
            }

            // Event listener untuk tombol
            if (btnVoucher) btnVoucher.addEventListener('click', setVoucherMode);
            if (btnMember) btnMember.addEventListener('click', setMemberMode);

            // Mode default saat halaman pertama kali dimuat
            setVoucherMode();
        });
    </script>
</body>
</html>