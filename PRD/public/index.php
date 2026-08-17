<?php
// Dynamic renderer for PKLconnect Login & Splash Screen
$bladeFile = __DIR__ . '/../resources/views/auth/login.blade.php';

if (file_exists($bladeFile)) {
    $content = file_get_contents($bladeFile);
    
    // Parse Blade directives to standard HTML
    $content = str_replace("{{ asset('css/style.css') }}", "css/style.css", $content);
    $content = str_replace("{{ asset('images/illustration.png') }}", "images/illustration.png", $content);
    $content = str_replace("{{ asset('js/app.js') }}", "js/app.js", $content);
    $content = str_replace("{{ date('Y') }}", date('Y'), $content);
    $content = str_replace("{{ old('role', 'siswa') === 'siswa' ? 'active' : '' }}", "active", $content);
    $content = str_replace("{{ old('role') === 'mitra' ? 'active' : '' }}", "", $content);
    $content = str_replace("{{ old('role', 'siswa') }}", "siswa", $content);
    $content = str_replace("{{ old('username') }}", "", $content);
    $content = str_replace("{{ old('remember') ? 'checked' : '' }}", "", $content);
    $content = str_replace("{{ route('login') }}", "#", $content);
    $content = str_replace("{{ route('register') }}", "#", $content);
    $content = str_replace("{{ route('password.request') }}", "#", $content);
    $content = str_replace("@csrf", '<input type="hidden" name="_token" value="demo-token">', $content);
    
    // Strip error block Blade tags
    $content = preg_replace('/@if\s*\(session\(\'error\'\)\).*?@elseif\s*\(\$errors->any\(\)\).*?@else/s', '', $content);
    $content = str_replace('@endif', '', $content);

    echo $content;
} else {
    echo "<h1>View login.blade.php tidak ditemukan</h1>";
}
