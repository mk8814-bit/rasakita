<?php
$viewsDir = __DIR__ . '/resources/views';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));
foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        $orig = '{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';
        $new = '@if(auth()->user()->avatar) <img src="{{ asset(\'storage/\' . auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"> @else {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} @endif';
        if (strpos($content, $orig) !== false) {
            file_put_contents($file->getPathname(), str_replace($orig, $new, $content));
            echo "Replaced in " . $file->getPathname() . "\n";
        }
    }
}
