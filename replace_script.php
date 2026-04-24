<?php
$dir = new RecursiveDirectoryIterator('.');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/\.(php|html|css|js|md)$/');
$search = '/courier-system/';
$replace = '/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/';
$count = 0;
foreach($files as $file) {
    if (strpos($file->getPathname(), 'replace_script.php') !== false) continue;
    $path = $file->getPathname();
    $content = file_get_contents($path);
    if (strpos($content, $search) !== false) {
        $newContent = str_replace($search, $replace, $content);
        file_put_contents($path, $newContent);
        $count++;
    }
}
echo 'Replaced in ' . $count . ' files.';
