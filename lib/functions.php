<?php
/*
 *  Jirafeau, your web file repository
 *  Copyright (C) 2008  Julien "axolotl" BERNARD <axolotl@magieeternelle.org>
 *  Copyright (C) 2015  Jerome Jutteau <jerome@jutteau.fr>
 *  Copyright (C) 2024  Jirafeau project <https://gitlab.com/jirafeau> (see AUTHORS.md)
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU Affero General Public License as
 *  published by the Free Software Foundation, either version 3 of the
 *  License, or (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU Affero General Public License for more details.
 *
 *  You should have received a copy of the GNU Affero General Public License
 *  along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * Translate a string id, falling back to a default when the active locale
 * has no entry for it (t() returns 'FIX ME' for a pinned language that is
 * missing the key).
 * @return string translated text or the provided fallback
 */
function jirafeau_t_or_default($string_id, $fallback)
{
    $translated = t($string_id);
    if ($translated === false || $translated === '' || $translated === 'FIX ME') {
        return $fallback;
    }
    return $translated;
}

/**
 * Transform a string in a path by separating each letters by a '/'.
 * @return path finishing with a '/'
 */
function s2p($s)
{
    $block_size = 8;
    $p = '';
    for ($i = 0; $i < strlen($s); $i++) {
        $p .= $s[$i];
        if (($i + 1) % $block_size == 0) {
            $p .= '/';
        }
    }
    if (strlen($s) % $block_size != 0) {
        $p .= '/';
    }
    return $p;
}

/**
 * Convert base 16 to base 64
 * @returns A string based on 64 characters (0-9, a-z, A-Z, "-" and "_")
 */
function base_16_to_64($num)
{
    $m = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ-_';
    $hex2bin = array('0000',  # 0
                      '0001',  # 1
                      '0010',  # 2
                      '0011',  # 3
                      '0100',  # 4
                      '0101',  # 5
                      '0110',  # 6
                      '0111',  # 7
                      '1000',  # 8
                      '1001',  # 9
                      '1010',  # a
                      '1011',  # b
                      '1100',  # c
                      '1101',  # d
                      '1110',  # e
                      '1111'); # f
    $o = '';
    $b = '';
    $i = 0;
    # Convert long hex string to bin.
    $size = strlen($num);
    for ($i = 0; $i < $size; $i++) {
        $b .= $hex2bin[hexdec($num[$i])];
    }
    # Convert long bin to base 64.
    $size *= 4;
    for ($i = $size - 6; $i >= 0; $i -= 6) {
        $o = $m[bindec(substr($b, $i, 6))] . $o;
    }
    # Some few bits remaining ?
    if ($i < 0 && $i > -6) {
        $o = $m[bindec(substr($b, 0, $i + 6))] . $o;
    }
    return $o;
}

/**
  * Generate a random code.
  * @param $l code length
  * @return  random code.
  */
function jirafeau_gen_random($l)
{
    if ($l <= 0) {
        return 42;
    }

    $code = '';
    for ($i = 0; $i < $l; $i++) {
        $code .= dechex(rand(0, 15));
    }

    return $code;
}

function jirafeau_gen_download_pass($length, $allowed_chars)
{
    if ($length <= 0) {
        return false;
    }
    $pass = '';
    for ($i = 0; $i < $length; $i++) {
        $pass .= $allowed_chars[rand(0, strlen($allowed_chars) - 1)];
    }

    return $pass;
}

function is_ssl()
{
    if (isset($_SERVER['HTTPS'])) {
        if ('on' == strtolower($_SERVER['HTTPS']) ||
             '1' == $_SERVER['HTTPS']) {
            return true;
        }
    } elseif (isset($_SERVER['SERVER_PORT']) && ('443' == $_SERVER['SERVER_PORT'])) {
        return true;
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        if ($_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
            return true;
        }
    }
    return false;
}

function jirafeau_human_size($octets)
{
    $u = array('B', 'KB', 'MB', 'GB', 'TB');
    $o = max($octets, 0);
    $p = min(floor(($o ? log($o) : 0) / log(1024)), count($u) - 1);
    $o /= pow(1024, $p);
    return round($o, 1) . $u[$p];
}

// Convert UTC timestamp to a datetime field
function jirafeau_get_datetimefield($timestamp)
{
    $ts = date_create('@' . $timestamp);
    $content = '<span class="datetime" data-datetime="' . date_format($ts, 'Y-m-d H:i') . '">'
        . date_format($ts, 'Y-m-d H:i') . ' (GMT)</span>';

    return $content;
}

function jirafeau_fatal_error($errorText, $cfg = array())
{
    echo '<div class="error"><h2>Error</h2><p>' . $errorText . '</p></div>';
    require(JIRAFEAU_ROOT . 'lib/template/footer.php');
    exit;
}

function jirafeau_clean_rm_link($link)
{
    $p = s2p("$link");
    if (file_exists(VAR_LINKS . $p . $link)) {
        unlink(VAR_LINKS . $p . $link);
    }
    if (file_exists(VAR_LINKS . $p . $link . '_download')) {
        unlink(VAR_LINKS . $p . $link . '_download');
    }
    $parse = VAR_LINKS . $p;
    $scan = array();
    while (file_exists($parse)
           && ($scan = scandir($parse))
           && count($scan) == 2 // '.' and '..' folders => empty.
           && basename($parse) != basename(VAR_LINKS)) {
        rmdir($parse);
        $parse = substr($parse, 0, strlen($parse) - strlen(basename($parse)) - 1);
    }
}

function jirafeau_clean_rm_file($hash)
{
    $p = s2p("$hash");
    $f = VAR_FILES . $p . $hash;
    if (file_exists($f) && is_file($f)) {
        unlink($f);
    }
    if (file_exists($f . '_count') && is_file($f . '_count')) {
        unlink($f . '_count');
    }
    $parse = VAR_FILES . $p;
    $scan = array();
    while (file_exists($parse)
           && ($scan = scandir($parse))
           && count($scan) == 2 // '.' and '..' folders => empty.
           && basename($parse) != basename(VAR_FILES)) {
        rmdir($parse);
        $parse = substr($parse, 0, strlen($parse) - strlen(basename($parse)) - 1);
    }
}

/**
 * transforms a php.ini string representing a value in an integer
 * @param $value the value from php.ini
 * @returns an integer for this value
 */
function jirafeau_ini_to_bytes($value)
{
    $modifier = substr($value, -1);
    $bytes = substr($value, 0, -1);
    switch (strtoupper($modifier)) {
        default:
            return intval($value);
            break;
        case 'P':
            $bytes *= 1024;
            // no break
        case 'T':
            $bytes *= 1024;
            // no break
        case 'G':
            $bytes *= 1024;
            // no break
        case 'M':
            $bytes *= 1024;
            // no break
        case 'K':
            $bytes *= 1024;
    }
    return $bytes;
}

/**
 * gets the maximum upload size according to php.ini
 * @returns the maximum upload size in bytes
 */
function jirafeau_get_max_upload_size_bytes()
{
    return min(
        jirafeau_ini_to_bytes(ini_get('post_max_size')),
        jirafeau_ini_to_bytes(ini_get('upload_max_filesize'))
    );
}

/**
 * gets the maximum upload size according to php.ini
 * @returns the maximum upload size string
 */
function jirafeau_get_max_upload_size()
{
    return jirafeau_human_size(jirafeau_get_max_upload_size_bytes());
}

/**
 * get the maximal upload size for a data chunk in async uploads
 * @param max_upload_chunk_size_bytes
 */
function jirafeau_get_max_upload_chunk_size_bytes($max_upload_chunk_size_bytes = 0)
{
    if ($max_upload_chunk_size_bytes == 0) {
        $size = jirafeau_get_max_upload_size_bytes();
        // Jirafeau must choose an arbitrary number as PHP config does not give any limit nor $max_upload_chunk_size_bytes
        if ($size == 0) {
            return 10000000; // 10MB
        }
        return $size;
    }
    $size = min(
        jirafeau_get_max_upload_size_bytes(),
        $max_upload_chunk_size_bytes
    );
    if ($size == 0) {
        return $max_upload_chunk_size_bytes;
    }
    return $size;
}

/**
 * gets a string explaining the error
 * @param $code the error code
 * @returns a string explaining the error
 */
function jirafeau_upload_errstr($code)
{
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return t('Your file exceeds the maximum authorized file size. ');

        case UPLOAD_ERR_PARTIAL:
        case UPLOAD_ERR_NO_FILE:
            return
                t('Your file was not uploaded correctly. You may succeed in retrying. ');

        case UPLOAD_ERR_NO_TMP_DIR:
        case UPLOAD_ERR_CANT_WRITE:
        case UPLOAD_ERR_EXTENSION:
            return t('Internal error. You may not succeed in retrying. ');
    }
    return t('Unknown error. ');
}

/** Remove link and it's file
 * @param $link the link's name (hash)
 */

function jirafeau_delete_link($link)
{
    $l = jirafeau_get_link($link);
    if (!count($l)) {
        return;
    }

    jirafeau_clean_rm_link($link);

    $hash = $l['hash'];
    $p = s2p("$hash");

    $counter = 1;
    if (file_exists(VAR_FILES . $p . $hash. '_count')) {
        $content = file(VAR_FILES . $p . $hash. '_count');
        $counter = trim($content[0]);
    }
    $counter--;

    if ($counter >= 1) {
        $handle = fopen(VAR_FILES . $p . $hash. '_count', 'w');
        fwrite($handle, $counter);
        fclose($handle);
    }

    if ($counter == 0) {
        jirafeau_clean_rm_file($hash);
    }
}

/**
 * Delete a file and it's links.
 */
function jirafeau_delete_file($hash)
{
    $count = 0;
    /* Get all links files. */
    $stack = array(VAR_LINKS);
    while (($d = array_shift($stack)) && $d != null) {
        $dir = scandir($d);

        foreach ($dir as $node) {
            if (strcmp($node, '.') == 0 || strcmp($node, '..') == 0 ||
                preg_match('/\.tmp/i', "$node")) {
                continue;
            }

            if (is_dir($d . $node)) {
                /* Push new found directory. */
                $stack[] = $d . $node . '/';
            } elseif (is_file($d . $node)) {
                /* Read link informations. */
                $l = jirafeau_get_link(basename($node));
                if (!count($l)) {
                    continue;
                }
                if ($l['hash'] == $hash) {
                    $count++;
                    jirafeau_delete_link($node);
                }
            }
        }
    }
    jirafeau_clean_rm_file($hash);
    return $count;
}


/** hash file's content
 * @param $method hash method, see 'file_hash' option. Valid methods are 'md5', 'md5_outside' or 'random'
 * @param $file_path file to hash
 * @returns hash string
 */
function jirafeau_hash_file($method, $file_path)
{
    switch ($method) {
        case 'md5_outside':
            return jirafeau_md5_outside($file_path);
        case 'md5':
            return md5_file($file_path);
        case 'random':
            return jirafeau_gen_random(32);
    }
    return md5_file($file_path);
}

/** hash part of file: start, end and size.
 * This is a partial file hash, faster but weaker.
 * @param $file_path file to hash
 * @returns hash string
 */
function jirafeau_md5_outside($file_path)
{
    $out = false;
    $handle = fopen($file_path, 'r');
    if ($handle === false) {
        return false;
    }
    $size = filesize($file_path);
    if ($size === false) {
        goto err;
    }
    $first = fread($handle, 64);
    if ($first === false) {
        goto err;
    }
    if (fseek($handle, $size < 64 ? 0 : $size - 64) == -1) {
        goto err;
    }
    $last = fread($handle, 64);
    if ($last === false) {
        goto err;
    }
    $out = md5($first . $last . $size);
    err:
    fclose($handle);
    return $out;
}

/**
 * handles an uploaded file
 * @param $file the file struct given by $_FILE[]
 * @param $one_time_download is the file a one time download ?
 * @param $key if not empty, protect the file with this key
 * @param $time the time of validity of the file
 * @param $ip uploader's ip
 * @param $crypt boolean asking to crypt or not
 * @param $link_name_length size of the link name
 * @returns an array containing some information
 *   'error' => information on possible errors
 *   'link' => the link name of the uploaded file
 *   'delete_link' => the link code to delete file
 */
function jirafeau_upload($file, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method)
{
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return (array(
                 'error' =>
                   array('has_error' => true,
                          'why' => jirafeau_upload_errstr($file['error'])),
                 'link' => '',
                 'delete_link' => ''));
    }
    return jirafeau_add_file($file, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method);
}

function jirafeau_uploaded_files_array($files)
{
    $out = array();
    if (!isset($files['name'])) {
        return $out;
    }

    if (is_array($files['name'])) {
        for ($i = 0; $i < count($files['name']); $i++) {
            $out[] = array(
                'name' => $files['name'][$i],
                'type' => isset($files['type'][$i]) ? $files['type'][$i] : '',
                'tmp_name' => isset($files['tmp_name'][$i]) ? $files['tmp_name'][$i] : '',
                'error' => isset($files['error'][$i]) ? $files['error'][$i] : UPLOAD_ERR_NO_FILE,
                'size' => isset($files['size'][$i]) ? $files['size'][$i] : 0
            );
        }
    } else {
        $out[] = $files;
    }

    return $out;
}

function jirafeau_zip_entry_name($name, &$used_names)
{
    $name = str_replace('\\', '/', $name);
    $segments = explode('/', $name);
    $safe_segments = array();
    foreach ($segments as $segment) {
        $segment = preg_replace('/[[:cntrl:]]+/', '_', $segment);
        $segment = trim($segment, " \t\n\r\0\x0B.");
        if ($segment === '' || $segment === '.' || $segment === '..') {
            continue;
        }
        if (strlen($segment) > 120) {
            $segment = substr($segment, 0, 120);
        }
        $safe_segments[] = $segment;
    }
    if (count($safe_segments) === 0) {
        $safe_segments[] = 'file';
    }
    $name = implode('/', $safe_segments);

    $candidate = $name;
    $index = 2;
    while (isset($used_names[$candidate])) {
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $directory = dirname($name);
        $basename = basename($name);
        $base_name = $extension === '' ? $basename : substr($basename, 0, -strlen($extension) - 1);
        $duplicate_name = $base_name . ' (' . $index . ')' . ($extension === '' ? '' : '.' . $extension);
        $candidate = ($directory === '.' ? '' : $directory . '/') . $duplicate_name;
        $index++;
    }
    $used_names[$candidate] = true;

    return $candidate;
}

function jirafeau_create_zip_from_uploads($files, $max_file_size)
{
    if (!class_exists('ZipArchive')) {
        return array('error' => array('has_error' => true, 'why' => 'PHP Zip extension is not available.'));
    }

    $uploaded_files = jirafeau_uploaded_files_array($files);
    if (count($uploaded_files) === 0) {
        return array('error' => array('has_error' => true, 'why' => 'No files were uploaded.'));
    }

    $max_bytes = $max_file_size > 0 ? $max_file_size * 1024 * 1024 : 0;
    $total_size = 0;
    foreach ($uploaded_files as $file) {
        if ($file['error'] != UPLOAD_ERR_OK) {
            return array('error' => array('has_error' => true, 'why' => jirafeau_upload_errstr($file['error'])));
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return array('error' => array('has_error' => true, 'why' => jirafeau_upload_errstr(UPLOAD_ERR_NO_FILE)));
        }
        $total_size += intval($file['size']);
        if ($max_bytes > 0 && $total_size > $max_bytes) {
            return array('error' => array('has_error' => true, 'why' => 'The selected files exceed the maximum authorized file size.'));
        }
    }

    $tmp_name = tempnam(VAR_ASYNC, 'zip_');
    if ($tmp_name === false) {
        return array('error' => array('has_error' => true, 'why' => 'Cannot create a temporary zip file.'));
    }

    $zip = new ZipArchive();
    if ($zip->open($tmp_name, ZipArchive::OVERWRITE) !== true) {
        if (file_exists($tmp_name)) {
            unlink($tmp_name);
        }
        return array('error' => array('has_error' => true, 'why' => 'Cannot open a temporary zip file.'));
    }

    $used_names = array();
    foreach ($uploaded_files as $file) {
        $entry_name = jirafeau_zip_entry_name($file['name'], $used_names);
        if (!$zip->addFile($file['tmp_name'], $entry_name)) {
            $zip->close();
            unlink($tmp_name);
            return array('error' => array('has_error' => true, 'why' => 'Cannot add a file to the zip archive.'));
        }
    }

    if (!$zip->close()) {
        unlink($tmp_name);
        return array('error' => array('has_error' => true, 'why' => 'Cannot finalize the zip archive.'));
    }

    $zip_size = filesize($tmp_name);
    if ($zip_size === false) {
        unlink($tmp_name);
        return array('error' => array('has_error' => true, 'why' => 'Cannot read the zip archive size.'));
    }
    if ($max_bytes > 0 && $zip_size > $max_bytes) {
        unlink($tmp_name);
        return array('error' => array('has_error' => true, 'why' => 'The zip archive exceeds the maximum authorized file size.'));
    }

    return array(
        'error' => array('has_error' => false, 'why' => ''),
        'tmp_name' => $tmp_name,
        'name' => 'files-' . date('Ymd-His') . '.zip',
        'type' => 'application/zip',
        'size' => $zip_size
    );
}

function jirafeau_upload_zip($files, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method, $max_file_size)
{
    $zip_file = jirafeau_create_zip_from_uploads($files, $max_file_size);
    if (empty($zip_file)) {
        return array(
            'error' => array('has_error' => true, 'why' => 'Zip archive was not created.'),
            'link' => '',
            'delete_link' => ''
        );
    }
    if ($zip_file['error']['has_error']) {
        return array(
            'error' => $zip_file['error'],
            'link' => '',
            'delete_link' => ''
        );
    }

    $res = jirafeau_add_file(
        $zip_file,
        $one_time_download,
        $key,
        $time,
        $ip,
        $crypt,
        $link_name_length,
        $file_hash_method,
        'move'
    );

    if (!empty($res) && !$res['error']['has_error']) {
        $res['file_name'] = $zip_file['name'];
        $res['mime_type'] = $zip_file['type'];
    } elseif (file_exists($zip_file['tmp_name'])) {
        unlink($zip_file['tmp_name']);
    }

    return $res;
}

function jirafeau_zip_async_ref_path($ref)
{
    return VAR_ASYNC . s2p("$ref") . "$ref";
}

function jirafeau_zip_async_data_path($ref, $file_index)
{
    return VAR_ASYNC . s2p("$ref") . "$ref" . '_' . intval($file_index) . '_data';
}

function jirafeau_zip_async_write_ref($ref, $a, $next_code, $consumed_code = '')
{
    $path = jirafeau_zip_async_ref_path($ref);
    $content =
        $a['file_name'] . NL . $a['mime_type'] . NL . $a['key'] . NL .
        $a['time'] . NL . $a['onetime'] . NL . $a['ip'] . NL .
        time() . NL . $next_code . NL . json_encode($a['entries']) . NL .
        json_encode($a['sizes']) . NL . json_encode($a['directories']) . NL .
        $consumed_code . NL;
    /* Write atomically so a failure never leaves a truncated ref file that
       would make the whole in-progress transfer unreadable. */
    $tmp = tempnam(dirname($path), 'zipref_');
    if ($tmp === false || file_put_contents($tmp, $content) === false) {
        if ($tmp !== false && file_exists($tmp)) {
            unlink($tmp);
        }
        return false;
    }
    if (!rename($tmp, $path)) {
        unlink($tmp);
        return false;
    }
    return true;
}

function jirafeau_get_zip_async_ref($ref)
{
    $out = array();
    $refinfos = jirafeau_zip_async_ref_path($ref);

    if (!file_exists($refinfos)) {
        return $out;
    }

    $c = file($refinfos);
    if ($c === false || count($c) < 10) {
        return $out;
    }

    $entries = json_decode(trim($c[8]), true);
    $sizes = json_decode(trim($c[9]), true);
    if (!is_array($entries) || !is_array($sizes) || count($entries) !== count($sizes)) {
        return $out;
    }

    $out['file_name'] = trim($c[0]);
    $out['mime_type'] = trim($c[1]);
    $out['key'] = trim($c[2], NL);
    $out['time'] = trim($c[3]);
    $out['onetime'] = trim($c[4]);
    $out['ip'] = trim($c[5]);
    $out['last_edited'] = trim($c[6]);
    $out['next_code'] = trim($c[7]);
    $out['entries'] = $entries;
    $out['sizes'] = $sizes;
    $out['directories'] = count($c) >= 11 ? json_decode(trim($c[10]), true) : array();
    if (!is_array($out['directories'])) {
        return array();
    }
    /* Code that produced the current next_code, used to recognise idempotent
       retries after a lost response (see jirafeau_zip_async_push). */
    $out['consumed_code'] = count($c) >= 12 ? trim($c[11]) : '';
    return $out;
}

function jirafeau_zip_async_current_size($ref, $entry_count)
{
    $size = 0;
    for ($i = 0; $i < $entry_count; $i++) {
        $path = jirafeau_zip_async_data_path($ref, $i);
        if (file_exists($path)) {
            $file_size = filesize($path);
            if ($file_size !== false) {
                $size += $file_size;
            }
        }
    }
    return $size;
}

function jirafeau_zip_async_init($filenames, $filesizes, $one_time, $key, $time, $ip, $directories = array())
{
    if (!class_exists('ZipArchive')) {
        return 'Error: PHP Zip extension is not available.';
    }
    if (!is_array($filenames) || !is_array($filesizes) ||
        count($filesizes) !== count($filenames) || !is_array($directories) ||
        (count($filenames) === 0 && count($directories) === 0)) {
        return 'Error: missing filenames.';
    }

    $used_names = array();
    $entries = array();
    $sizes = array();
    foreach ($filenames as $index => $filename) {
        if (!is_numeric($filesizes[$index]) || intval($filesizes[$index]) < 0) {
            return 'Error: invalid file size.';
        }
        $entries[] = jirafeau_zip_entry_name($filename, $used_names);
        $sizes[] = intval($filesizes[$index]);
    }
    $safe_directories = array();
    foreach ($directories as $directory) {
        $safe_directories[] = jirafeau_zip_entry_name($directory, $used_names);
    }

    /* Create temporary folder. */
    $ref = '';
    $p = '';
    $code = jirafeau_gen_random(4);
    do {
        $ref = jirafeau_gen_random(32);
        $p = VAR_ASYNC . s2p($ref);
    } while (file_exists($p));
    @mkdir($p, 0755, true);
    if (!file_exists($p)) {
        return 'Error: cannot create async folder.';
    }

    /* sha256 password or empty */
    $password = '';
    if (!empty($key)) {
        $password = '[SHA256]' . hash('sha256', $key);
    }

    $a = array(
        'file_name' => 'files-' . date('Ymd-His') . '.zip',
        'mime_type' => 'application/zip',
        'key' => $password,
        'time' => $time,
        'onetime' => $one_time ? 'O' : 'R',
        'ip' => $ip,
        'entries' => $entries,
        'sizes' => $sizes,
        'directories' => $safe_directories
    );

    if (!jirafeau_zip_async_write_ref($ref, $a, $code)) {
        jirafeau_async_delete($ref);
        return 'Error: cannot write async zip information.';
    }

    foreach ($entries as $index => $entry) {
        if (!touch(jirafeau_zip_async_data_path($ref, $index))) {
            jirafeau_async_delete($ref);
            return 'Error: cannot initialize async zip data.';
        }
    }

    return $ref . NL . $code;
}

function jirafeau_zip_async_push($ref, $file_index, $data, $code, $max_file_size)
{
    $a = jirafeau_get_zip_async_ref($ref);
    if (count($a) == 0) {
        return "Error: cannot find transfer";
    }
    if ($a['next_code'] != "$code") {
        /* Idempotent retry: the previous chunk was committed and its code
           rotated, but the client never received the response and is retrying
           with the just-consumed code. Acknowledge it without appending again
           instead of failing the whole transfer. */
        if (!empty($a['consumed_code']) && $a['consumed_code'] === "$code") {
            return $a['next_code'];
        }
        return "Error: bad transfer code";
    }
    $file_index = intval($file_index);
    if ($file_index < 0 || $file_index >= count($a['entries'])) {
        return "Error: bad file index";
    }
    if ($data['error'] != UPLOAD_ERR_OK) {
        if ($data['error'] == UPLOAD_ERR_INI_SIZE || $data['error'] == UPLOAD_ERR_FORM_SIZE) {
            return "Error 23";
        }
        $data_details = print_r($data, true);
        return "Error: upload error: {$data_details}";
    }
    if (empty($data['tmp_name'])) {
        return "Error: missing tmp_name";
    }
    if (!is_uploaded_file($data['tmp_name'])) {
        return "Error: tmp_name may not be uploaded";
    }

    $r_path = $data['tmp_name'];
    $w_path = jirafeau_zip_async_data_path($ref, $file_index);
    $current_file_size = file_exists($w_path) ? filesize($w_path) : 0;
    $incoming_size = filesize($r_path);

    if ($current_file_size === false || $incoming_size === false ||
        $current_file_size + $incoming_size > $a['sizes'][$file_index]) {
        jirafeau_async_delete($ref);
        return "Error: uploaded data exceeds expected file size";
    }

    if ($max_file_size > 0 &&
        jirafeau_zip_async_current_size($ref, count($a['entries'])) + $incoming_size > $max_file_size * 1024 * 1024) {
        jirafeau_async_delete($ref);
        return "Error: file size is above upload limit";
    }

    $r = fopen($r_path, 'rb');
    $w = fopen($w_path, 'ab');
    if ($r === false || $w === false) {
        if ($r !== false) {
            fclose($r);
        }
        if ($w !== false) {
            fclose($w);
        }
        /* Transient I/O error: keep the transfer intact and ask the client to
           retry this chunk (the code was not rotated, so the retry re-applies
           cleanly) rather than destroying every already-uploaded file. */
        return "Error 24";
    }
    while (!feof($r)) {
        if (fwrite($w, fread($r, 1024)) === false) {
            /* Roll back this chunk's partial append so a retry is idempotent. */
            @ftruncate($w, $current_file_size);
            fclose($r);
            fclose($w);
            return "Error 24";
        }
    }
    fclose($r);
    fclose($w);
    unlink($r_path);

    $next_code = jirafeau_gen_random(4);
    if (!jirafeau_zip_async_write_ref($ref, $a, $next_code, $code)) {
        /* Undo the append so the (still-valid) previous code can retry. */
        $rollback = fopen($w_path, 'r+');
        if ($rollback !== false) {
            @ftruncate($rollback, $current_file_size);
            fclose($rollback);
        }
        return "Error 24";
    }

    return $next_code;
}

function jirafeau_zip_async_end($ref, $code, $crypt, $link_name_length, $file_hash_method, $max_file_size = 0)
{
    $a = jirafeau_get_zip_async_ref($ref);
    if (count($a) == 0 || $a['next_code'] != "$code") {
        return "Error: bad code for ending transfer";
    }

    $tmp_name = tempnam(VAR_ASYNC, 'zip_');
    if ($tmp_name === false) {
        jirafeau_async_delete($ref);
        return "Error: cannot create zip file";
    }

    $zip = new ZipArchive();
    if ($zip->open($tmp_name, ZipArchive::OVERWRITE) !== true) {
        unlink($tmp_name);
        jirafeau_async_delete($ref);
        return "Error: cannot open zip file";
    }

    foreach ($a['directories'] as $directory_name) {
        if (!$zip->addEmptyDir($directory_name)) {
            $zip->close();
            if (file_exists($tmp_name)) {
                unlink($tmp_name);
            }
            jirafeau_async_delete($ref);
            return "Error: cannot add directory to zip";
        }
    }

    foreach ($a['entries'] as $i => $entry_name) {
        $data_path = jirafeau_zip_async_data_path($ref, $i);
        if (!file_exists($data_path) || filesize($data_path) !== $a['sizes'][$i]) {
            $zip->close();
            if (file_exists($tmp_name)) {
                unlink($tmp_name);
            }
            jirafeau_async_delete($ref);
            return "Error: missing uploaded file";
        }
        if (!$zip->addFile($data_path, $entry_name)) {
            $zip->close();
            if (file_exists($tmp_name)) {
                unlink($tmp_name);
            }
            jirafeau_async_delete($ref);
            return "Error: cannot add file to zip";
        }
    }

    if (!$zip->close()) {
        if (file_exists($tmp_name)) {
            unlink($tmp_name);
        }
        jirafeau_async_delete($ref);
        return "Error: cannot finalize zip file";
    }

    $zip_size = filesize($tmp_name);
    if ($zip_size === false) {
        if (file_exists($tmp_name)) {
            unlink($tmp_name);
        }
        jirafeau_async_delete($ref);
        return "Error: cannot read zip file size";
    }
    if ($max_file_size > 0 && $zip_size > $max_file_size * 1024 * 1024) {
        if (file_exists($tmp_name)) {
            unlink($tmp_name);
        }
        jirafeau_async_delete($ref);
        return "Error: zip file is above upload limit";
    }

    $zip_file = array(
        'tmp_name' => $tmp_name,
        'name' => $a['file_name'],
        'type' => 'application/zip',
        'size' => $zip_size
    );

    $res = jirafeau_add_file(
        $zip_file,
        $a['onetime'] == 'O',
        $a['key'],
        $a['time'],
        $a['ip'],
        $crypt,
        $link_name_length,
        $file_hash_method,
        'move',
        true
    );

    if (empty($res) || $res['error']['has_error']) {
        if (file_exists($tmp_name)) {
            unlink($tmp_name);
        }
        return "Error: " . $res['error']['why'];
    }

    jirafeau_async_delete($ref);
    return $res['link'] . NL . $res['delete_link'] . NL . urlencode($res['crypt_key']) .
        NL . rawurlencode($a['file_name']) . NL . rawurlencode('application/zip');
}

function jirafeau_http_status_code($headers)
{
    for ($i = count($headers) - 1; $i >= 0; $i--) {
        if (preg_match('/^HTTP\/\S+\s+(\d{3})/i', $headers[$i], $m)) {
            return intval($m[1]);
        }
    }
    return 0;
}

function jirafeau_http_header($headers, $name)
{
    $name = strtolower($name);
    for ($i = count($headers) - 1; $i >= 0; $i--) {
        $header = $headers[$i];
        $pos = strpos($header, ':');
        if ($pos === false) {
            continue;
        }
        if (strtolower(trim(substr($header, 0, $pos))) === $name) {
            return trim(substr($header, $pos + 1));
        }
    }
    return '';
}

function jirafeau_url_path_normalize($path)
{
    $segments = explode('/', $path);
    $out = array();
    foreach ($segments as $segment) {
        if ($segment === '' || $segment === '.') {
            continue;
        }
        if ($segment === '..') {
            array_pop($out);
            continue;
        }
        $out[] = $segment;
    }
    return '/' . implode('/', $out);
}

function jirafeau_url_resolve($base_url, $location)
{
    $location = trim($location);
    if ($location === '') {
        return false;
    }
    if (parse_url($location, PHP_URL_SCHEME) !== null) {
        return $location;
    }

    $base = parse_url($base_url);
    if ($base === false || empty($base['scheme']) || empty($base['host'])) {
        return false;
    }

    if (strpos($location, '//') === 0) {
        return $base['scheme'] . ':' . $location;
    }

    $authority = $base['scheme'] . '://' . $base['host'];
    if (isset($base['port'])) {
        $authority .= ':' . $base['port'];
    }

    $query = '';
    if ($location[0] === '?') {
        $path = isset($base['path']) ? $base['path'] : '/';
        $query = $location;
    } else {
        $location_parts = explode('?', $location, 2);
        $location_path = $location_parts[0];
        if (isset($location_parts[1])) {
            $query = '?' . $location_parts[1];
        }

        if (isset($location_path[0]) && $location_path[0] === '/') {
            $path = $location_path;
        } else {
            $base_path = isset($base['path']) ? $base['path'] : '/';
            $base_dir = preg_replace('#/[^/]*$#', '/', $base_path);
            if ($base_dir === null || $base_dir === '') {
                $base_dir = '/';
            }
            $path = $base_dir . $location_path;
        }
    }

    return $authority . jirafeau_url_path_normalize($path) . $query;
}

/**
 * Validate a remote URL and resolve it to a set of vetted IP addresses.
 * Resolution happens exactly once here so the caller can pin the connection
 * to a validated address, closing the DNS-rebinding (TOCTOU) window between
 * validation and the actual fetch.
 * @return array('error' => string) on failure, otherwise
 *   array('error' => '', 'scheme' => ..., 'host' => ..., 'port' => int|null, 'ips' => array())
 */
function jirafeau_remote_url_resolve($url)
{
    $parts = parse_url($url);
    if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
        return array('error' => 'Remote URL is invalid.');
    }

    $scheme = strtolower($parts['scheme']);
    if ($scheme !== 'http' && $scheme !== 'https') {
        return array('error' => 'Only http and https URLs are allowed.');
    }

    if (!empty($parts['user']) || !empty($parts['pass'])) {
        return array('error' => 'URLs with embedded credentials are not allowed.');
    }

    $host = trim($parts['host'], '[]');
    $ips = array();
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        $ips[] = $host;
    } else {
        $dns_record_types = defined('DNS_AAAA') ? DNS_A + DNS_AAAA : DNS_A;
        $records = function_exists('dns_get_record') ? @dns_get_record($host, $dns_record_types) : false;
        if (is_array($records)) {
            foreach ($records as $record) {
                if (!empty($record['ip'])) {
                    $ips[] = $record['ip'];
                }
                if (!empty($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }
        if (empty($ips)) {
            $ipv4_records = @gethostbynamel($host);
            if (is_array($ipv4_records)) {
                $ips = array_merge($ips, $ipv4_records);
            }
        }
    }

    if (empty($ips)) {
        return array('error' => 'Remote host cannot be resolved.');
    }

    foreach ($ips as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return array('error' => 'Remote URL resolves to a private or reserved address.');
        }
    }

    return array(
        'error' => '',
        'scheme' => $scheme,
        'host' => $host,
        'port' => isset($parts['port']) ? intval($parts['port']) : null,
        'ips' => array_values(array_unique($ips))
    );
}

function jirafeau_remote_url_validation_error($url)
{
    $resolved = jirafeau_remote_url_resolve($url);
    return $resolved['error'];
}

/**
 * Rewrite a URL so its host component is replaced by a specific (already
 * validated) IP address, so the socket connects exactly to that address
 * instead of re-resolving the hostname.
 */
function jirafeau_remote_url_with_ip($url, $ip)
{
    $parts = parse_url($url);
    if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
        return false;
    }
    $host_literal = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? '[' . $ip . ']' : $ip;
    $result = strtolower($parts['scheme']) . '://' . $host_literal;
    if (isset($parts['port'])) {
        $result .= ':' . intval($parts['port']);
    }
    $result .= isset($parts['path']) ? $parts['path'] : '';
    if (isset($parts['query'])) {
        $result .= '?' . $parts['query'];
    }
    return $result;
}

function jirafeau_remote_filename_from_headers($headers, $url)
{
    $name = '';
    $disposition = jirafeau_http_header($headers, 'Content-Disposition');
    if (!empty($disposition)) {
        if (preg_match('/filename\*=([^;\r\n]+)/i', $disposition, $m)) {
            $name = trim($m[1], " \t\"'");
            if (stripos($name, "UTF-8''") === 0) {
                $name = substr($name, 7);
            }
            $name = rawurldecode($name);
        } elseif (preg_match('/filename="?([^";\r\n]+)"?/i', $disposition, $m)) {
            $name = $m[1];
        }
    }

    if ($name === '') {
        $path = parse_url($url, PHP_URL_PATH);
        if (!empty($path)) {
            $name = rawurldecode(basename($path));
        }
    }

    $name = preg_replace('/[[:cntrl:]\/\\\\]+/', '_', $name);
    $name = trim($name, " \t\n\r\0\x0B.");
    if ($name === '') {
        $name = 'remote-file';
    }
    if (strlen($name) > 255) {
        $name = substr($name, 0, 255);
    }
    return $name;
}

function jirafeau_remote_mime_from_headers($headers, $file_path)
{
    $type = jirafeau_http_header($headers, 'Content-Type');
    if (!empty($type)) {
        $type_parts = explode(';', $type, 2);
        $type = trim($type_parts[0]);
    }
    if (empty($type) && function_exists('mime_content_type')) {
        $type = mime_content_type($file_path);
    }
    return empty($type) ? 'application/octet-stream' : $type;
}

function jirafeau_download_remote_url($url, $max_file_size, $progress_link = null)
{
    $url = trim($url);
    $max_bytes = $max_file_size > 0 ? $max_file_size * 1024 * 1024 : 0;
    $redirects_left = 5;
    $current_url = $url;
    $last_progress_touch = time();

    while ($redirects_left >= 0) {
        $resolved = jirafeau_remote_url_resolve($current_url);
        if (!empty($resolved['error'])) {
            return array('error' => array('has_error' => true, 'why' => $resolved['error']));
        }

        /* Pin the connection to a validated IP so the http/https wrapper does
           not re-resolve the hostname (DNS-rebinding protection). The original
           host is preserved for the Host header and TLS validation/SNI. */
        $pinned_url = jirafeau_remote_url_with_ip($current_url, $resolved['ips'][0]);
        if ($pinned_url === false) {
            return array('error' => array('has_error' => true, 'why' => 'Remote URL is invalid.'));
        }
        $host_header = $resolved['host'];
        if ($resolved['port'] !== null) {
            $host_header .= ':' . $resolved['port'];
        }

        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'follow_location' => 0,
                'ignore_errors' => true,
                'timeout' => 30,
                'header' => "Accept: */*\r\nUser-Agent: Jirafeau remote URL importer\r\nHost: " . $host_header . "\r\n"
            ),
            'ssl' => array(
                'peer_name' => $resolved['host'],
                'verify_peer' => true,
                'verify_peer_name' => true,
                'SNI_enabled' => true
            )
        ));

        $http_response_header = array();
        $input = @fopen($pinned_url, 'rb', false, $context);
        if ($input === false) {
            return array('error' => array('has_error' => true, 'why' => 'Remote URL cannot be opened.'));
        }

        $headers = isset($http_response_header) ? $http_response_header : array();
        $status = jirafeau_http_status_code($headers);
        if ($status >= 300 && $status < 400) {
            $location = jirafeau_http_header($headers, 'Location');
            fclose($input);
            if ($location === '') {
                return array('error' => array('has_error' => true, 'why' => 'Remote URL redirected without a Location header.'));
            }
            $next_url = jirafeau_url_resolve($current_url, $location);
            if ($next_url === false) {
                return array('error' => array('has_error' => true, 'why' => 'Remote URL redirect is invalid.'));
            }
            $current_url = $next_url;
            $redirects_left--;
            continue;
        }

        if ($status < 200 || $status >= 300) {
            fclose($input);
            return array('error' => array('has_error' => true, 'why' => 'Remote URL returned HTTP status ' . $status . '.'));
        }

        $content_length = jirafeau_http_header($headers, 'Content-Length');
        if ($max_bytes > 0 && $content_length !== '' && intval($content_length) > $max_bytes) {
            fclose($input);
            return array('error' => array('has_error' => true, 'why' => 'Remote file exceeds the maximum authorized file size.'));
        }

        $tmp_name = tempnam(VAR_ASYNC, 'url_');
        if ($tmp_name === false) {
            fclose($input);
            return array('error' => array('has_error' => true, 'why' => 'Cannot create a temporary file for the remote download.'));
        }

        $output = fopen($tmp_name, 'wb');
        if ($output === false) {
            fclose($input);
            unlink($tmp_name);
            return array('error' => array('has_error' => true, 'why' => 'Cannot write the temporary remote download.'));
        }

        $size = 0;
        while (!feof($input)) {
            $chunk = fread($input, 1024 * 1024);
            if ($chunk === false) {
                fclose($input);
                fclose($output);
                unlink($tmp_name);
                return array('error' => array('has_error' => true, 'why' => 'Cannot read from the remote URL.'));
            }
            if ($chunk === '') {
                $metadata = stream_get_meta_data($input);
                if (!empty($metadata['timed_out'])) {
                    fclose($input);
                    fclose($output);
                    unlink($tmp_name);
                    return array('error' => array('has_error' => true, 'why' => 'Remote URL download timed out.'));
                }
                continue;
            }
            /* Keep a long-running import's state fresh so the async cleanup
               cron does not reap it mid-download. */
            if ($progress_link !== null && time() - $last_progress_touch >= 30) {
                jirafeau_touch_remote_import($progress_link);
                $last_progress_touch = time();
            }
            $size += strlen($chunk);
            if ($max_bytes > 0 && $size > $max_bytes) {
                fclose($input);
                fclose($output);
                unlink($tmp_name);
                return array('error' => array('has_error' => true, 'why' => 'Remote file exceeds the maximum authorized file size.'));
            }
            if (fwrite($output, $chunk) === false) {
                fclose($input);
                fclose($output);
                unlink($tmp_name);
                return array('error' => array('has_error' => true, 'why' => 'Cannot write the remote download.'));
            }
        }

        fclose($input);
        fclose($output);

        return array(
            'error' => array('has_error' => false, 'why' => ''),
            'tmp_name' => $tmp_name,
            'name' => jirafeau_remote_filename_from_headers($headers, $current_url),
            'type' => jirafeau_remote_mime_from_headers($headers, $tmp_name),
            'size' => $size
        );
    }

    return array('error' => array('has_error' => true, 'why' => 'Remote URL has too many redirects.'));
}

function jirafeau_remote_import_path($link)
{
    return VAR_ASYNC . s2p($link) . $link . '_remote';
}

function jirafeau_remote_import_lock_path($link)
{
    return VAR_ASYNC . s2p($link) . $link . '_remote.lock';
}

function jirafeau_get_remote_import($link)
{
    $path = jirafeau_remote_import_path($link);
    if (!file_exists($path)) {
        return array();
    }

    $contents = file_get_contents($path);
    if ($contents === false) {
        return array();
    }
    $state = json_decode($contents, true);
    return is_array($state) ? $state : array();
}

function jirafeau_write_remote_import($state)
{
    $path = jirafeau_remote_import_path($state['link']);
    $dir = dirname($path);
    if (!file_exists($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }

    $json = json_encode($state);
    $tmp = tempnam($dir, $state['link'] . '_remote_');
    if ($json === false || $tmp === false || file_put_contents($tmp, $json) === false) {
        if ($tmp !== false && file_exists($tmp)) {
            unlink($tmp);
        }
        return false;
    }
    if (!rename($tmp, $path)) {
        unlink($tmp);
        return false;
    }
    return true;
}

function jirafeau_remote_import_lock($link)
{
    $path = jirafeau_remote_import_lock_path($link);
    $dir = dirname($path);
    if (!file_exists($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }
    $handle = fopen($path, 'c');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        if ($handle !== false) {
            fclose($handle);
        }
        return false;
    }
    return $handle;
}

function jirafeau_remote_import_unlock($handle)
{
    if ($handle !== false) {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function jirafeau_cleanup_remote_import($link)
{
    $paths = array(jirafeau_remote_import_path($link), jirafeau_remote_import_lock_path($link));
    foreach ($paths as $path) {
        if (file_exists($path)) {
            @unlink($path);
        }
    }
    $dir = dirname(jirafeau_remote_import_path($link));
    while (is_dir($dir) && basename($dir) !== basename(VAR_ASYNC)) {
        if (!@rmdir($dir)) {
            break;
        }
        $dir = dirname($dir);
    }
}

/**
 * Refresh the last_edited timestamp of a still-running remote import so the
 * async cleanup does not delete an in-progress (but slow) download.
 */
function jirafeau_touch_remote_import($link)
{
    $handle = jirafeau_remote_import_lock($link);
    if ($handle === false) {
        return;
    }
    $state = jirafeau_get_remote_import($link);
    if (!empty($state) && isset($state['status']) && $state['status'] === 'running') {
        $state['last_edited'] = time();
        jirafeau_write_remote_import($state);
    }
    jirafeau_remote_import_unlock($handle);
}

function jirafeau_delete_remote_import($link)
{
    $handle = jirafeau_remote_import_lock($link);
    $path = jirafeau_remote_import_path($link);
    if (file_exists($path)) {
        unlink($path);
    }
    jirafeau_remote_import_unlock($handle);
    jirafeau_cleanup_remote_import($link);
}

function jirafeau_remote_import_reference($link_name_length)
{
    $link_name_length = max(1, intval($link_name_length));
    do {
        $reference = substr(base_16_to_64(bin2hex(random_bytes(16))), 0, $link_name_length);
    } while (file_exists(VAR_LINKS . s2p($reference) . $reference)
        || file_exists(jirafeau_remote_import_path($reference)));
    return $reference;
}

function jirafeau_init_remote_import($url, $one_time_download, $key, $time, $ip, $crypt, $link_name_length)
{
    $url = trim($url);
    $validation_error = jirafeau_remote_url_validation_error($url);
    if ($validation_error !== '') {
        return array('error' => array('has_error' => true, 'why' => $validation_error));
    }

    $link = jirafeau_remote_import_reference($link_name_length);
    $delete_link = jirafeau_gen_random(5);
    $job_code = bin2hex(random_bytes(16));
    $crypt_key = '';
    if ($crypt && extension_loaded('sodium')) {
        $crypt_key = bin2hex(random_bytes(SODIUM_CRYPTO_STREAM_XCHACHA20_KEYBYTES / 2));
    }
    $name = jirafeau_remote_filename_from_headers(array(), $url);
    $state = array(
        'status' => 'pending',
        'url' => $url,
        'link' => $link,
        'delete_link' => $delete_link,
        'job_code' => $job_code,
        'file_name' => $name,
        'key' => empty($key) ? '' : '[SHA256]' . hash('sha256', $key),
        'time' => $time,
        'onetime' => $one_time_download,
        'ip' => $ip,
        'crypt' => $crypt,
        'crypt_key' => $crypt_key,
        'last_edited' => time(),
        'error' => ''
    );
    if (!jirafeau_write_remote_import($state)) {
        return array('error' => array('has_error' => true, 'why' => 'Cannot create the remote import task.'));
    }

    return array(
        'error' => array('has_error' => false, 'why' => ''),
        'link' => $link,
        'delete_link' => $delete_link,
        'crypt_key' => $crypt_key,
        'file_name' => $name,
        'mime_type' => '',
        'job_code' => $job_code
    );
}

function jirafeau_run_remote_import($link, $job_code, $file_hash_method, $max_file_size)
{
    if (empty(jirafeau_get_remote_import($link))) {
        return array('error' => array('has_error' => true, 'why' => 'Remote import task is invalid.'));
    }
    $lock = jirafeau_remote_import_lock($link);
    if ($lock === false) {
        return array('error' => array('has_error' => true, 'why' => 'Cannot lock the remote import task.'));
    }
    $state = jirafeau_get_remote_import($link);
    if (empty($state) || empty($state['job_code']) || !hash_equals($state['job_code'], $job_code)) {
        jirafeau_remote_import_unlock($lock);
        return array('error' => array('has_error' => true, 'why' => 'Remote import task is invalid.'));
    }
    if ($state['status'] !== 'pending') {
        jirafeau_remote_import_unlock($lock);
        return array('error' => array('has_error' => false, 'why' => ''));
    }
    $state['status'] = 'running';
    $state['last_edited'] = time();
    jirafeau_write_remote_import($state);
    jirafeau_remote_import_unlock($lock);

    @set_time_limit(0);
    ignore_user_abort(true);
    $remote_file = jirafeau_download_remote_url($state['url'], $max_file_size, $link);

    $lock = jirafeau_remote_import_lock($link);
    if ($lock === false) {
        if (!empty($remote_file['tmp_name']) && file_exists($remote_file['tmp_name'])) {
            unlink($remote_file['tmp_name']);
        }
        return array('error' => array('has_error' => true, 'why' => 'Cannot lock the remote import task.'));
    }
    $current_state = jirafeau_get_remote_import($link);
    if (empty($current_state)) {
        if (!empty($remote_file['tmp_name']) && file_exists($remote_file['tmp_name'])) {
            unlink($remote_file['tmp_name']);
        }
        jirafeau_remote_import_unlock($lock);
        jirafeau_cleanup_remote_import($link);
        return array('error' => array('has_error' => false, 'why' => ''));
    }
    if (empty($remote_file) || $remote_file['error']['has_error']) {
        $current_state['status'] = 'failed';
        $current_state['error'] = empty($remote_file) ? 'Remote download did not return a file.' : $remote_file['error']['why'];
        $current_state['last_edited'] = time();
        jirafeau_write_remote_import($current_state);
        jirafeau_remote_import_unlock($lock);
        return array('error' => array('has_error' => true, 'why' => $current_state['error']));
    }

    $res = jirafeau_add_file(
        $remote_file,
        $current_state['onetime'],
        $current_state['key'],
        $current_state['time'],
        $current_state['ip'],
        $current_state['crypt'],
        strlen($link),
        $file_hash_method,
        'move',
        true,
        $current_state['crypt_key'],
        $link,
        $current_state['delete_link']
    );
    if (empty($res) || $res['error']['has_error']) {
        if (file_exists($remote_file['tmp_name'])) {
            unlink($remote_file['tmp_name']);
        }
        $current_state['status'] = 'failed';
        $current_state['error'] = empty($res) ? 'Remote import failed.' : $res['error']['why'];
        $current_state['last_edited'] = time();
        jirafeau_write_remote_import($current_state);
    } else {
        /* Expose the authoritative name/type resolved from the download so the
           caller can correct the provisional (URL-derived) name shown at init. */
        $res['file_name'] = $remote_file['name'];
        $res['mime_type'] = $remote_file['type'];
        $state_path = jirafeau_remote_import_path($link);
        if (file_exists($state_path)) {
            unlink($state_path);
        }
    }
    $completed = !empty($res) && !$res['error']['has_error'];
    jirafeau_remote_import_unlock($lock);
    if ($completed) {
        jirafeau_cleanup_remote_import($link);
    }
    return $res;
}

function jirafeau_import_url($url, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method, $max_file_size)
{
    $remote_file = jirafeau_download_remote_url($url, $max_file_size);
    if (empty($remote_file)) {
        return array(
            'error' => array('has_error' => true, 'why' => 'Remote download did not return a file.'),
            'link' => '',
            'delete_link' => ''
        );
    }
    if ($remote_file['error']['has_error']) {
        return array(
            'error' => $remote_file['error'],
            'link' => '',
            'delete_link' => ''
        );
    }

    $res = jirafeau_add_file(
        $remote_file,
        $one_time_download,
        $key,
        $time,
        $ip,
        $crypt,
        $link_name_length,
        $file_hash_method,
        'move'
    );

    if (!empty($res) && !$res['error']['has_error']) {
        $res['file_name'] = $remote_file['name'];
        $res['mime_type'] = $remote_file['type'];
    } elseif (file_exists($remote_file['tmp_name'])) {
        unlink($remote_file['tmp_name']);
    }

    return $res;
}

/**
 *
 * @param bool $crypt_module_enabled
 * @param string $file_path
 * @return array [bool, string]
 */
function jirafeau_handle_add_file_encryption($crypt_module_enabled, $file_path, $crypt_key = '')
{
    /* Crypt file if option is enabled. */
    $crypted = false;
    if ($crypt_module_enabled == true && !(extension_loaded('sodium') == true)) {
        error_log("PHP extension sodium not loaded, won't encrypt in Jirafeau");
    }
    if ($crypt_module_enabled == true && extension_loaded('sodium') == true) {
        $crypt_key = jirafeau_encrypt_file($file_path, $file_path.'.crypt', $crypt_key);
        if (strlen($crypt_key) > 0) {
            if (rename($file_path.'.crypt', $file_path) === true) {
                $crypted = true;
            }
        }
    }

    return [$crypted, $crypt_key];
}

/**
 * adds an uploaded or copy/linked local file
 * @param $file the file struct given by $_FILE[]
 * @param $one_time_download is the file a one time download ?
 * @param $key if not empty, protect the file with this key
 * @param $time the time of validity of the file
 * @param $ip uploader's ip
 * @param $crypt boolean asking to crypt or not
 * @param $link_name_length size of the link name
 * @param $is_upload, determines if the file is uploaded, linked from a local path, or moved from a local temporary path
 * @param $key_is_hashed, whether $key already contains Jirafeau's stored password hash
 * @return array  an array containing some information
 *   'error' => information on possible errors
 *   'link' => the link name of the uploaded file
 *   'delete_link' => the link code to delete file
 */
function jirafeau_add_file($file, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method, $is_upload = true, $key_is_hashed = false, $requested_crypt_key = '', $requested_link = '', $requested_delete_link = '')
{
    // TODO needs to be adapted
    if ($is_upload === 'move') {
        $move_operation = 'rename';
    } else {
        $move_operation = $is_upload ? 'move_uploaded_file' : 'symlink';
    }

    /* array representing no error */
    $noerr = array('has_error' => false, 'why' => '');

    $crypted = false;
    $crypt_key = '';
    list($crypted, $crypt_key) = jirafeau_handle_add_file_encryption($crypt, $file['tmp_name'], $requested_crypt_key);

    /* file information */
    $hash = jirafeau_hash_file($file_hash_method, $file['tmp_name']);
    $name = str_replace(NL, '', trim($file['name']));
    $mime_type = $file['type'];
    $size = $file['size'];

    /* does file already exist ? */
    $rc = false;
    $p = s2p("$hash");
    if (file_exists(VAR_FILES . $p .  $hash)) {
        $rc = unlink($file['tmp_name']);
    } elseif (
        (file_exists(VAR_FILES . $p) || @mkdir(VAR_FILES . $p, 0755, true)) &&
        $move_operation($file['tmp_name'], VAR_FILES . $p . $hash)) {
        $rc = true;
    }
    if (!$rc) {
        return (array(
                 'error' =>
                   array('has_error' => true,
                          'why' => t('INTERNAL_ERROR_DEL')),
                 'link' => '',
                 'delete_link' => ''));
    }

    /* Increment or create count file. */
    $counter = 0;
    if (file_exists(VAR_FILES . $p . $hash . '_count')) {
        $content = file(VAR_FILES . $p . $hash. '_count');
        $counter = trim($content[0]);
    }
    $counter++;
    $handle = fopen(VAR_FILES . $p . $hash. '_count', 'w');
    fwrite($handle, $counter);
    fclose($handle);

    /* Create delete code. */
    $delete_link_code = empty($requested_delete_link) ? jirafeau_gen_random(5) : $requested_delete_link;

    /* hash password or empty. */
    $password = '';
    if (!empty($key)) {
        $password = $key_is_hashed ? $key : '[SHA256]' . hash('sha256', $key);
    }

    /* create link file */
    $link_tmp_name =  VAR_LINKS . $hash . rand(0, 10000) . '.tmp';
    $handle = fopen($link_tmp_name, 'w');
    fwrite(
        $handle,
        $name . NL. $mime_type . NL. $size . NL. $password . NL. $time .
            NL . $hash. NL . ($one_time_download ? 'O' : 'R') . NL . time() .
            NL . $ip . NL. $delete_link_code . NL . ($crypted ? 'C2' : 'O')
    );
    fclose($handle);
    $hash_link = empty($requested_link) ? substr(base_16_to_64(md5_file($link_tmp_name)), 0, $link_name_length) : $requested_link;
    $l = s2p("$hash_link");
    if (!@mkdir(VAR_LINKS . $l, 0755, true) ||
        !rename($link_tmp_name, VAR_LINKS . $l . $hash_link)) {
        if (file_exists($link_tmp_name)) {
            unlink($link_tmp_name);
        }

        $counter--;
        if ($counter >= 1) {
            $handle = fopen(VAR_FILES . $p . $hash. '_count', 'w');
            fwrite($handle, $counter);
            fclose($handle);
        } else {
            jirafeau_clean_rm_file($hash_link);
        }
        return array(
                 'error' =>
                   array('has_error' => true,
                          'why' => t('Internal error during file creation. ')),
                 'link' => '',
                 'delete_link' => '');
    }
    return array( 'error' => $noerr,
                  'link' => $hash_link,
                  'delete_link' => $delete_link_code,
                  'crypt_key' => $crypt_key);
}

function jirafeau_admin_list_table($name, $file_hash, $link_hash, $visitor_function = null)
{
    echo '<fieldset><legend>';
    if (!empty($name)) {
        echo t('FILENAME') . ": " . jirafeau_escape($name);
    }
    if (!empty($file_hash)) {
        echo t('FILE') . ": " . jirafeau_escape($file_hash);
    }
    if (!empty($link_hash)) {
        echo t('LINK') . ": " . jirafeau_escape($link_hash);
    }
    if (empty($name) && empty($file_hash) && empty($link_hash)) {
        echo t('LS_FILES');
    }
    echo '</legend>';
    echo '<table>';
    echo '<tr>';
    echo '<th></th>';
    echo '<th>' . t('ACTION') . '</th>';
    echo '</tr>';
    if ($visitor_function != null) {
        $visitor_function($name, $file_hash, $link_hash);
    }
    echo '</table></fieldset>';
}

/**
 * Tells if a mime-type is viewable in a browser
 * @param $mime the mime type
 * @returns a boolean telling if a mime type is viewable
 */
function jirafeau_is_viewable($mime)
{
    if (!empty($mime)) {
        $viewable = array('image', 'video', 'audio');
        $decomposed = explode('/', $mime);
        if (in_array($decomposed[0], $viewable) && stripos($mime, 'image/svg+xml') === false && strpos($mime, ',') === false) {
            return true;
        }
        $viewable = array('text/plain');
        if (in_array($mime, $viewable)) {
            return true;
        }
    }
    return false;
}

// Error handling functions.
//! Global array that contains all registered errors.
$error_list = array();

/**
 * Adds an error to the list of errors.
 * @param $title the error's title
 * @param $description is a human-friendly description of the problem.
 */
function add_error($title, $description)
{
    global $error_list;
    $error_list[] = '<p>' . $title. '<br />' . $description. '</p>';
}

/**
 * Informs whether any error has been registered yet.
 * @return true if there are errors.
 */
function has_error()
{
    global $error_list;
    return !empty($error_list);
}

/**
 * Displays all the errors.
 */
function show_errors()
{
    if (has_error()) {
        global $error_list;
        echo '<div class="error">';
        foreach ($error_list as $error) {
            echo $error;
        }
        echo '</div>';
    }
}

function check_errors($cfg)
{
    if (!($cfg['installation_done'] === true)) {
        if (file_exists(JIRAFEAU_ROOT . 'install.php')) {
            header('Location: install.php');
            exit;
        } else {
            add_error(t('INSTALL_FILE_NOT_FOUND_TITLE'), t('INSTALL_FILE_NOT_FOUND_DESC'));
        }
    }

    if (!is_writable(VAR_FILES)) {
        add_error(t('FILE_DIR_W'), VAR_FILES);
    }

    if (!is_writable(VAR_LINKS)) {
        add_error(t('LINK_DIR_W'), VAR_LINKS);
    }

    if (!is_writable(VAR_ASYNC)) {
        add_error(t('ASYNC_DIR_W'), VAR_ASYNC);
    }

    if ($cfg['enable_crypt'] && $cfg['litespeed_workaround']) {
        add_error(t('INCOMPATIBLE_OPTIONS_W'), 'enable_crypt=true<br>litespeed_workaround=true');
    }

    if ($cfg['one_time_download'] && $cfg['litespeed_workaround']) {
        add_error(t('INCOMPATIBLE_OPTIONS_W'), 'one_time_download=true<br>litespeed_workaround=true');
    }
}

/**
 * Read link information
 * @return array containing information.
 */
function jirafeau_get_link($hash)
{
    $out = array();
    $link = VAR_LINKS . s2p("$hash") . $hash;

    if (!file_exists($link)) {
        return $out;
    }

    $c = file($link);
    $out['file_name'] = trim($c[0]);
    $out['mime_type'] = trim($c[1]);
    $out['file_size'] = trim($c[2]);
    $out['key'] = trim($c[3], NL);
    $out['time'] = trim($c[4]);
    $out['hash'] = trim($c[5]);
    $out['onetime'] = trim($c[6]);
    $out['upload_date'] = trim($c[7]);
    $out['ip'] = trim($c[8]);
    $out['link_code'] = trim($c[9]);
    $out['crypted'] = trim($c[10]) == 'C2';
    $out['crypted_legacy'] = trim($c[10]) == 'C';

    return $out;
}

/**
 * List files in admin interface.
 */
function jirafeau_admin_list($name, $file_hash, $link_hash)
{
    $function = function ($name, $file_hash, $link_hash) {
        /* Get all links files. */
        $stack = array(VAR_LINKS);
        while (($d = array_shift($stack)) && $d != null) {
            $dir = scandir($d);
            foreach ($dir as $node) {
                if (strcmp($node, '.') == 0 || strcmp($node, '..') == 0 ||
                    preg_match('/\.tmp/i', "$node")) {
                    continue;
                }
                if (is_dir($d . $node)) {
                    /* Push new found directory. */
                    $stack[] = $d . $node . '/';
                } elseif (is_file($d . $node)) {
                    /* Read link information. */
                    $l = jirafeau_get_link($node);
                    if (!count($l)) {
                        continue;
                    }

                    /* Filter. */
                    if (!empty($name) && !@preg_match("/$name/i", jirafeau_escape($l['file_name']))) {
                        continue;
                    }
                    if (!empty($file_hash) && $file_hash != $l['hash']) {
                        continue;
                    }
                    if (!empty($link_hash) && $link_hash != $node) {
                        continue;
                    }

                    /* Get download statistics */
                    $ld = jirafeau_get_download_stats($node);
                    /* Print link information. */
                    echo '<tr>';
                    echo '<td><strong>';

                    if (!$l['crypted'] && !$l['crypted_legacy']) {
                        echo'<a href="f.php?h='. jirafeau_escape($node) .'" title="' .
                        t('DL_PAGE') . '">' . jirafeau_escape($l['file_name']) . '</a>';
                    } else {
                        echo jirafeau_escape($l['file_name']);
                    }

                    echo '</strong><br/>';

                    echo t('TYPE') . ': ' . jirafeau_escape($l['mime_type']) . '<br/>';
                    echo t('SIZE') . ': ' . jirafeau_human_size($l['file_size']) . '<br>';
                    echo t('EXPIRE') . ': ' . ($l['time'] == -1 ? '∞' : jirafeau_get_datetimefield($l['time'])) . '<br/>';
                    echo t('ONETIME') . ': ' . ($l['onetime'] == 'O' ? t('YES') : t('NO')) . '<br/>';
                    echo t('ENCRYPTED') . ': ' . (($l['crypted'] || $l['crypted_legacy']) ? t('YES') : t('NO')) . '<br/>';
                    echo t('UPLOAD_DATE') . ': ' . jirafeau_get_datetimefield($l['upload_date']) . '<br/>';
                    if (strlen($l['ip']) > 0) {
                        echo t('ORIGIN') . ': ' . $l['ip'] . '<br/>';
                    }
                    echo t('DOWNLOAD_COUNT') . ': ' . $ld['count'] . '<br/>';
                    if ($ld['count'] > 0) {
                        echo t('DOWNLOAD_DATE') . ': ' . jirafeau_get_datetimefield($ld['date']) . '<br/>';
                        echo t('DOWNLOAD_IP') . ': ' . $ld['ip'] . '<br/>';
                    }
                    echo '</td><td>';

                    if (!$l['crypted'] && !$l['crypted_legacy']) {
                        echo '<form method="post">' .
                        '<input type = "hidden" name = "action" value = "download"/>' .
                        '<input type = "hidden" name = "link" value = "' . $node . '"/>' .
                        jirafeau_admin_csrf_field() .
                        '<input type = "submit" value = "' . t('DL') . '" />' .
                        '</form>';
                    }

                    echo '<form method="post">' .
                    '<input type = "hidden" name = "action" value = "delete_link"/>' .
                    '<input type = "hidden" name = "link" value = "' . $node . '"/>' .
                    jirafeau_admin_csrf_field() .
                    '<input type = "submit" value = "' . t('DEL_LINK') . '" />' .
                    '</form>' .
                    '<form method="post">' .
                    '<input type = "hidden" name = "action" value = "delete_file"/>' .
                    '<input type = "hidden" name = "hash" value = "' . $l['hash'] . '"/>' .
                    jirafeau_admin_csrf_field() .
                    '<input type = "submit" value = "' . t('DEL_FILE_LINKS') . '" />' .
                    '</form>' .
                    '</td>';
                    echo '</tr>';
                }
            }
        }
    };

    jirafeau_admin_list_table($name, $file_hash, $link_hash, $function);
}

/**
 * Clean expired files.
 * @return number of cleaned files.
 */
function jirafeau_admin_clean()
{
    $count = 0;
    /* Get all links files. */
    $stack = array(VAR_LINKS);
    while (($d = array_shift($stack)) && $d != null) {
        $dir = scandir($d);

        foreach ($dir as $node) {
            if (strcmp($node, '.') == 0 || strcmp($node, '..') == 0 ||
                preg_match('/\.tmp/i', "$node")) {
                continue;
            }

            if (is_dir($d . $node)) {
                /* Push new found directory. */
                $stack[] = $d . $node . '/';
            } elseif (is_file($d . $node)) {
                /* Read link information. */
                $l = jirafeau_get_link(basename($node));
                if (!count($l)) {
                    continue;
                }
                $p = s2p($l['hash']);
                if ($l['time'] > 0 && $l['time'] < time() || // expired
                    !file_exists(VAR_FILES . $p . $l['hash']) || // invalid
                    !file_exists(VAR_FILES . $p . $l['hash'] . '_count')) { // invalid
                    jirafeau_delete_link($node);
                    $count++;
                }
            }
        }
    }
    return $count;
}


/**
 * Clean old async transfers.
 * @return number of cleaned files.
 */
function jirafeau_admin_clean_async()
{
    $count = 0;
    /* Get all links files. */
    $stack = array(VAR_ASYNC);
    while (($d = array_shift($stack)) && $d != null) {
        $dir = scandir($d);

        foreach ($dir as $node) {
            if (strcmp($node, '.') == 0 || strcmp($node, '..') == 0 ||
                preg_match('/\.tmp/i', "$node")) {
                continue;
            }

            if (is_dir($d . $node)) {
                /* Push new found directory. */
                $stack[] = $d . $node . '/';
            } elseif (is_file($d . $node)) {
                if (substr($node, -5) === '.lock') {
                    continue;
                }
                if (substr($node, -7) === '_remote') {
                    $link = substr($node, 0, -7);
                    $state = jirafeau_get_remote_import($link);
                    if (!empty($state) && time() - $state['last_edited'] > 3600) {
                        jirafeau_delete_remote_import($link);
                        $count++;
                    }
                    continue;
                }
                /* Read async information. */
                $a = jirafeau_get_async_ref(basename($node));
                if (!count($a)) {
                    continue;
                }
                /* Delete transfers older than 1 hour. */
                if (time() - $a['last_edited'] > 3600) {
                    jirafeau_async_delete(basename($node));
                    $count++;
                }
            }
        }
    }
    return $count;
}

/**
 * Better strval function for debug purposes
 */
function jirafeau_strval($value)
{
    if (gettype($value) == "boolean") {
        return $value ? 'true' : 'false';
    }
    return strval($value);
}

/**
 * Show file/folder permissions
 */
function jirafeau_fileperms($path)
{
    $out = substr(sprintf("%o", @fileperms($path)), -4) . ", ";
    $out .= "read " . (is_readable($path) ? "OK" : "KO") . ", ";
    $out .= "write " . (is_writable($path) ? "OK" : "KO");
    return $out;
}

/**
 * Show some useful informations for bug reporting.
 */
function jirafeau_admin_bug_report($cfg)
{
    $out = "<fieldset><legend>" . t('REPORTING_AN_ISSUE') . "</legend>";
    $out .= "If you have a problem related to Jirafeau, please <a href='" . JIRAFEAU_WEBSITE . "/-/issues'>open an issue</a>, explain your problem in english and copy-paste the following content:<br/><br/><code>";

    $out .= "# Jirafeau<br/>";
    $out .= "- version: " . JIRAFEAU_VERSION . "<br/>";
    $jirafeau_options = [
        'debug',
        'debug_enforce_classic_upload',
        'file_hash',
        'litespeed_workaround',
        'store_uploader_ip',
        'installation_done',
        'enable_crypt',
        'preview',
        'maximal_upload_size',
        'store_uploader_ip',
        'max_upload_chunk_size_bytes'
    ];
    foreach ($jirafeau_options as &$o) {
        $v = $cfg[$o];
        $out .= "- $o: " . jirafeau_strval($v) . " (" . gettype($v) . ")<br/>";
    }
    $out .= "<br/>";

    $out .= "# PHP options<br/>";
    $out .= "- php version: " . phpversion() . "<br/>";
    $out .= "- sodium version: " . phpversion('sodium') . "<br/>";
    $out .= "- mcrypt version: " . phpversion('mcrypt') . "<br/>";
    $php_options =  [
        'post_max_size',
        'upload_max_filesize',
        'safe_mode',
        'max_execution_time',
        'max_input_time'
    ];
    foreach ($php_options as &$o) {
        $v = ini_get($o);
        $out .= "- $o: " . jirafeau_strval($v) . " (" . gettype($v). ")<br/>";
    }
    $out .= "- can set_time_limit: " . (set_time_limit(0) ? "yes" : "no") . "<br/>";
    $out .= "<br/>";

    $out .= "# File permissions<br/>";
    $out .= "- 'var' folder permissions: " . jirafeau_fileperms($cfg['var_root']) . "<br/>";
    $out .= "- 'file' folder permissions: " . jirafeau_fileperms(VAR_FILES) . "<br/>";
    $out .= "- 'links' folder permissions: " . jirafeau_fileperms(VAR_LINKS) . "<br/>";
    $out .= "- 'async' folder permissions: " . jirafeau_fileperms(VAR_ASYNC) . "<br/>";
    $out .= "<br/>";

    $out .= "# Server details<br/>";
    $out .= "- server software: " . $_SERVER["SERVER_SOFTWARE"] . "<br/>";
    $out .= "<br/>";

    $out .= "# OS details<br/>";
    $out .= "- OS: " . php_uname() . "<br/>";
    $out .= "<br/>";

    $out .= "# Browser details<br/>";
    $out .= "<script type='text/javascript' lang='Javascript'>
        // @license magnet:?xt=urn:btih:0b31508aeb0634b347b8270c7bee4d411b5d4109&dn=agpl-3.0.txt AGPL-v3-or-Later
        document.write('- html5 support: ' + (check_html5_file_api() ? 'yes' : 'no') + '<br/>');
        document.write('- user agent: ' + navigator.userAgent + '<br/>');
        // @license-end
        </script>";
    $out .= "<br/>";

    $out .= "# Memory<br/>";
    $out .= "- memory_get_peak_usage: " . jirafeau_human_size(memory_get_peak_usage()) . "<br/>";

    $out .= "</code></fieldset>";
    return $out;
}

/**
 * Read async transfer information
 * @return array containing information.
 */
function jirafeau_get_async_ref($ref)
{
    $out = array();
    $refinfos = VAR_ASYNC . s2p("$ref") . "$ref";

    if (!file_exists($refinfos)) {
        return $out;
    }

    $c = file($refinfos);
    $out['file_name'] = trim($c[0]);
    $out['mime_type'] = trim($c[1]);
    $out['key'] = trim($c[2], NL);
    $out['time'] = trim($c[3]);
    $out['onetime'] = trim($c[4]);
    $out['ip'] = trim($c[5]);
    $out['last_edited'] = trim($c[6]);
    $out['next_code'] = trim($c[7]);
    return $out;
}

/**
 * Delete async transfer information
 */
function jirafeau_async_delete($ref)
{
    $p = s2p("$ref");
    if (file_exists(VAR_ASYNC . $p . $ref)) {
        unlink(VAR_ASYNC . $p . $ref);
    }
    if (file_exists(VAR_ASYNC . $p . $ref . '_data')) {
        unlink(VAR_ASYNC . $p . $ref . '_data');
    }
    if (file_exists(VAR_ASYNC . $p) && ($nodes = scandir(VAR_ASYNC . $p)) !== false) {
        foreach ($nodes as $node) {
            if (strpos($node, $ref . '_') === 0 && is_file(VAR_ASYNC . $p . $node)) {
                unlink(VAR_ASYNC . $p . $node);
            }
        }
    }
    $parse = VAR_ASYNC . $p;
    $scan = array();
    while (file_exists($parse)
           && ($scan = scandir($parse))
           && count($scan) == 2 // '.' and '..' folders => empty.
           && basename($parse) != basename(VAR_ASYNC)) {
        rmdir($parse);
        $parse = substr($parse, 0, strlen($parse) - strlen(basename($parse)) - 1);
    }
}

/**
  * Init a new asynchronous upload.
  * @param $filename Name of the file to send
  * @param $one_time One time upload parameter
  * @param $key eventual password (or blank)
  * @param $time time limit
  * @param $ip ip address of the client
  * @return a string containing a temporary reference followed by a code or a string starting with 'Error'
  */
function jirafeau_async_init($filename, $type, $one_time, $key, $time, $ip)
{
    /* Create temporary folder. */
    $ref = '';
    $p = '';
    $code = jirafeau_gen_random(4);
    do {
        $ref = jirafeau_gen_random(32);
        $p = VAR_ASYNC . s2p($ref);
    } while (file_exists($p));
    @mkdir($p, 0755, true);
    if (!file_exists($p)) {
        return 'Error: cannot create async folder.';
    }

    /* touch empty data file */
    $w_path = $p . $ref . '_data';
    touch($w_path);

    /* sha256 password or empty */
    $password = '';
    if (!empty($key)) {
        $password = '[SHA256]' . hash('sha256', $key);
    }

    /* Store information. */
    $p .= $ref;
    $handle = fopen($p, 'w');
    fwrite(
        $handle,
        str_replace(NL, '', trim($filename)) . NL .
            str_replace(NL, '', trim($type)) . NL . $password . NL .
            $time . NL . ($one_time ? 'O' : 'R') . NL . $ip . NL .
            time() . NL . $code . NL
    );
    fclose($handle);

    return $ref . NL . $code ;
}

/**
  * Append a piece of file on the asynchronous upload.
  * @param $ref asynchronous upload reference
  * @param $file piece of data
  * @param $code client code for this operation
  * @param $max_file_size maximum allowed file size
  * @return a string containing a next code to use or a string starting with 'Error'
  */
function jirafeau_async_push($ref, $data, $code, $max_file_size)
{
    /* Get async infos. */
    $a = jirafeau_get_async_ref($ref);

    /* Check some errors. */
    if (count($a) == 0) {
        return "Error: cannot find transfer";
    }
    if ($a['next_code'] != "$code") {
        return "Error: bad transfer code";
    }
    if ($data['error'] != UPLOAD_ERR_OK) {
        // Check error code in https://www.php.net/manual/en/features.file-upload.errors.php
        $data_details = print_r($data, true);
        return "Error: upload error: {$data_details}";
    }
    if (empty($data['tmp_name'])) {
        return "Error: missing tmp_name";
    }
    if (!is_uploaded_file($data['tmp_name'])) {
        return "Error: tmp_name may not be uploaded";
    }

    $p = s2p($ref);

    /* File path. */
    $r_path = $data['tmp_name'];
    $w_path = VAR_ASYNC . $p . $ref . '_data';

    /* Check that file size is not above upload limit. */
    if ($max_file_size > 0 &&
        filesize($r_path) + filesize($w_path) > $max_file_size * 1024 * 1024) {
        jirafeau_async_delete($ref);
        return "Error: file size is above upload limit";
    }

    /* Concatenate data. */
    $r = fopen($r_path, 'r');
    $w = fopen($w_path, 'a');
    while (!feof($r)) {
        if (fwrite($w, fread($r, 1024)) === false) {
            fclose($r);
            fclose($w);
            jirafeau_async_delete($ref);
            return "Error: cannot write file";
        }
    }
    fclose($r);
    fclose($w);
    unlink($r_path);

    /* Update async file. */
    $code = jirafeau_gen_random(4);
    $handle = fopen(VAR_ASYNC . $p . $ref, 'w');
    fwrite(
        $handle,
        $a['file_name'] . NL. $a['mime_type'] . NL. $a['key'] . NL .
            $a['time'] . NL . $a['onetime'] . NL . $a['ip'] . NL .
            time() . NL . $code . NL
    );
    fclose($handle);
    return $code;
}

/**
  * Finalize an asynchronous upload.
  * @param $ref asynchronous upload reference
  * @param $code client code for this operation
  * @param $crypt boolean asking to crypt or not
  * @param $link_name_length link name length
  * @return a string containing the download reference followed by a delete code or a string starting with 'Error'
  */
function jirafeau_async_end($ref, $code, $crypt, $link_name_length, $file_hash_method)
{
    /* Get async infos. */
    $a = jirafeau_get_async_ref($ref);
    if (count($a) == 0
        || $a['next_code'] != "$code") {
        return "Error: bad code for ending transfer";
    }

    /* Generate link infos. */
    $p = VAR_ASYNC . s2p($ref) . $ref . "_data";
    if (!file_exists($p)) {
        return "Error: referenced file does not exist";
    }

    /* Store filesize before encrypting the file */
    /* Otherwise we would send the size of the encrypted file and the data of the unencrypted file */
    /* This would break some browsers */
    $size = filesize($p);

    $crypted = false;
    $crypt_key = '';
    if ($crypt == true && extension_loaded('sodium') == true) {
        $crypt_key = jirafeau_encrypt_file($p, $p.'.crypt');
        if (strlen($crypt_key) > 0) {
            if (rename($p.'.crypt', $p) === true) {
                $crypted = true;
            }
        }
    }

    $hash = jirafeau_hash_file($file_hash_method, $p);
    $np = s2p($hash);
    $delete_link_code = jirafeau_gen_random(5);

    /* File already exist ? */
    if (!file_exists(VAR_FILES . $np)) {
        @mkdir(VAR_FILES . $np, 0755, true);
    }
    if (!file_exists(VAR_FILES . $np . $hash)) {
        rename($p, VAR_FILES . $np . $hash);
    }

    /* Increment or create count file. */
    $counter = 0;
    if (file_exists(VAR_FILES . $np . $hash . '_count')) {
        $content = file(VAR_FILES . $np . $hash. '_count');
        $counter = trim($content[0]);
    }
    $counter++;
    $handle = fopen(VAR_FILES . $np . $hash. '_count', 'w');
    fwrite($handle, $counter);
    fclose($handle);

    /* Create link. */
    $link_tmp_name =  VAR_LINKS . $hash . rand(0, 10000) . '.tmp';
    $handle = fopen($link_tmp_name, 'w');
    fwrite(
        $handle,
        $a['file_name'] . NL . $a['mime_type'] . NL . $size . NL .
            $a['key'] . NL . $a['time'] . NL . $hash . NL . $a['onetime'] . NL .
            time() . NL . $a['ip'] . NL . $delete_link_code . NL . ($crypted ? 'C2' : 'O')
    );
    fclose($handle);
    $hash_link = substr(base_16_to_64(md5_file($link_tmp_name)), 0, $link_name_length);
    $l = s2p("$hash_link");
    if (!@mkdir(VAR_LINKS . $l, 0755, true)) {
        return "Error: cannot create folder in LINKS";
    }
    if (!rename($link_tmp_name, VAR_LINKS . $l . $hash_link)) {
        return "Error: cannot rename file in LINKS";
    }

    /* Clean async upload. */
    jirafeau_async_delete($ref);
    return $hash_link . NL . $delete_link_code . NL . urlencode($crypt_key);
}

function jirafeau_crypt_create_iv($base, $size)
{
    $iv = '';
    while (strlen($iv) < $size) {
        $iv = $iv . $base;
    }
    $iv = substr($iv, 0, $size);
    return $iv;
}

/**
 * Crypt file using Sodium and returns decrypt key.
 * @param $fp_src file path to the file to crypt.
 * @param $fp_dst file path to the file to write crypted file (must not be the same).
 * @return key used to encrypt the file
 */
function jirafeau_encrypt_file($fp_src, $fp_dst, $crypt_key = '')
{
    $fs = filesize($fp_src);
    if ($fs === false || $fs == 0 || extension_loaded('sodium') == false || $fp_src == $fp_dst) {
        return '';
    }

    /* Generate key. */
    if ($crypt_key === '') {
        $crypt_key = bin2hex(random_bytes(SODIUM_CRYPTO_STREAM_XCHACHA20_KEYBYTES / 2));
    }
    /* Init module. */
    [$crypt_state, $crypt_header] = sodium_crypto_secretstream_xchacha20poly1305_init_push($crypt_key);
    /* Crypt file. */
    $r = fopen($fp_src, 'rb');
    $w = fopen($fp_dst, 'wb');
    fwrite($w, $crypt_header);

    for ($i = 0; $i < $fs; $i += JIRAFEAU_SODIUM_CHUNKSIZE) {
        $to_enc = fread($r, JIRAFEAU_SODIUM_CHUNKSIZE);
        $enc = sodium_crypto_secretstream_xchacha20poly1305_push($crypt_state, $to_enc);

        if (fwrite($w, $enc) === false) {
            return '';
        }
    }

    fclose($r);
    fclose($w);

    /* Cleanup. */
    sodium_memzero($crypt_state);

    return $crypt_key;
}

/**
 * Decrypt file using Sodium.
 * @param $fp_src file path to the file to decrypt.
 * @param $fp_dst file path to the file to write decrypted file (must not be the same).
 * @param $k decryption key
 * @return true if decryption succeeded, false otherwise
 */
function jirafeau_decrypt_file($fp_src, $fp_dst, $k)
{
    $fs = filesize($fp_src);
    if ($fs === false || $fs == 0 || extension_loaded('sodium') == false || $fp_src == $fp_dst) {
        return false;
    }

    /* Decrypt file. */
    $r = fopen($fp_src, 'rb');
    $w = fopen($fp_dst, 'wb');

    $crypt_header = fread($r, SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES);

    /* Init module. */
    $crypt_state = sodium_crypto_secretstream_xchacha20poly1305_init_pull($crypt_header, $k);

    /* Decrypt file. */

    for ($i = SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_HEADERBYTES; $i < $fs; $i += JIRAFEAU_SODIUM_CHUNKSIZE + SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_ABYTES) {
        $to_dec = fread($r, JIRAFEAU_SODIUM_CHUNKSIZE + SODIUM_CRYPTO_SECRETSTREAM_XCHACHA20POLY1305_ABYTES);
        [$dec, $crypt_tag] = sodium_crypto_secretstream_xchacha20poly1305_pull($crypt_state, $to_dec);

        if (fwrite($w, $dec) === false) {
            return false;
        }
    }

    fclose($r);
    fclose($w);

    /* Cleanup. */
    sodium_memzero($crypt_state);

    return true;
}

/**
 * Decrypt file using mcrypt.
 * @param $fp_src file path to the file to decrypt.
 * @param $fp_dst file path to the file to write decrypted file (could be the same).
 * @param $k string composed of the key and the iv separated by a point ('.')
 * @return true if decryption succeeded, false otherwise
 */
function jirafeau_decrypt_file_legacy($fp_src, $fp_dst, $k)
{
    $fs = filesize($fp_src);
    if ($fs === false || $fs == 0 || extension_loaded('mcrypt') == false) {
        return false;
    }

    /* Init module */
    $m = mcrypt_module_open('rijndael-256', '', 'ofb', '');
    /* Extract key and iv. */
    $crypt_key = $k;
    $hash_key = md5($crypt_key);
    $iv = jirafeau_crypt_create_iv($hash_key, mcrypt_enc_get_iv_size($m));
    /* Init module. */
    mcrypt_generic_init($m, $hash_key, $iv);
    /* Decrypt file. */
    $r = fopen($fp_src, 'r');
    $w = fopen($fp_dst, 'c');
    while (!feof($r)) {
        $dec = mdecrypt_generic($m, fread($r, 1024));
        if (fwrite($w, $dec) === false) {
            return false;
        }
    }
    fclose($r);
    fclose($w);
    /* Cleanup. */
    mcrypt_generic_deinit($m);
    mcrypt_module_close($m);
    return true;
}

/**
 * Check if Jirafeau is password protected for visitors.
 * @return true if Jirafeau is password protected, false otherwise.
 */
function jirafeau_has_upload_password($cfg)
{
    return count($cfg['upload_password']) > 0;
}

/**
 * Challenge password for a visitor.
 * @param $password password to be challenged
 * @return true if password is valid, false otherwise.
 */
function jirafeau_challenge_upload_password($cfg, $password)
{
    if (!jirafeau_has_upload_password($cfg)) {
        return false;
    }
    foreach ($cfg['upload_password'] as $p) {
        if ($password == $p) {
            return true;
        }
    }
    return false;
}

/**
 * Test if the given IP is whitelisted by the given list.
 *
 * @param $allowedIpList array of allowed IPs
 * @param $challengedIp IP to be challenged
 * @return true if IP is authorized, false otherwise.
 */
function jirafeau_challenge_ip($allowedIpList, $challengedIp)
{
    foreach ($allowedIpList as $i) {
        if ($i == $challengedIp) {
            return true;
        }
        // CIDR test for IPv4 only.
        if (strpos($i, '/') !== false) {
            list($subnet, $mask) = explode('/', $i);
            if ((ip2long($challengedIp) & ~((1 << (32 - $mask)) - 1)) == ip2long($subnet)) {
                return true;
            }
        }
    }
    return false;
}

/**
 * Check if Jirafeau has a restriction on the IP address for uploading.
 * @return true if uploading is IP restricted, false otherwise.
 */
function jirafeau_upload_has_ip_restriction($cfg)
{
    return count($cfg['upload_ip']) > 0;
}

/**
 * Test if visitor's IP is authorized to upload at all.
 *
 * @param $cfg configuration
 * @param $challengedIp IP to be challenged
 * @return true if IP is authorized, false otherwise.
 */
function jirafeau_challenge_upload_ip($cfg, $challengedIp)
{
    // If no IP address have been listed, allow upload from any IP
    if (!jirafeau_upload_has_ip_restriction($cfg)) {
        return true;
    }
    return jirafeau_challenge_ip($cfg['upload_ip'], $challengedIp);
}

/**
 * Test if visitor's IP is authorized to upload without a password.
 *
 * @param $cfg configuration
 * @param $challengedIp IP to be challenged
 * @return true if IP is authorized, false otherwise.
 */
function jirafeau_challenge_upload_ip_without_password($cfg, $challengedIp)
{
    return jirafeau_challenge_ip($cfg['upload_ip_nopassword'], $challengedIp);
}

/**
 * Test if visitor's IP is authorized or password is supplied and authorized
 * @param $ip IP to be challenged
 * @param $password password to be challenged
 * @return true if access is valid, false otherwise.
 */
function jirafeau_challenge_upload($cfg, $ip, $password)
{
    return jirafeau_challenge_upload_ip_without_password($cfg, $ip) ||
            (!jirafeau_has_upload_password($cfg) && !jirafeau_upload_has_ip_restriction($cfg)) ||
            (jirafeau_challenge_upload_password($cfg, $password) && jirafeau_challenge_upload_ip($cfg, $ip));
}

/**
 * Check if Jirafeau has a restriction on the IP address for accessing the admin interface.
 * @return true if admin interface is IP restricted, false otherwise.
 */
function jirafeau_admin_has_ip_restriction($cfg)
{
    return count($cfg['admin_ip']) > 0;
}

/**
 * Test if visitor's IP is authorized to access the admin interface.
 *
 * @param $cfg configuration
 * @param $challengedIp IP to be challenged
 * @return true if IP is authorized, false otherwise.
 */
function jirafeau_challenge_admin_ip($cfg, $challengedIp)
{
    // If no IP address have been listed, allow upload from any IP
    if (!jirafeau_admin_has_ip_restriction($cfg)) {
        return true;
    }
    return jirafeau_challenge_ip($cfg['admin_ip'], $challengedIp);
}

/** Tell if we have some HTTP headers generated by a proxy */
function has_http_forwarded()
{
    return
        !empty($_SERVER['HTTP_X_FORWARDED_FOR']) ||
        !empty($_SERVER['http_X_forwarded_for']);
}

/**
 * Generate IP list from HTTP headers generated by a proxy
 * @return  array of IP strings
 */
function get_ip_list_http_forwarded()
{
    $ip_list = array();
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $l = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        if ($l === false) {
            return array();
        }
        foreach ($l as $ip) {
            array_push($ip_list, preg_replace('/\s+/', '', $ip));
        }
    }
    if (!empty($_SERVER['http_X_forwarded_for'])) {
        $l = explode(',', $_SERVER['http_X_forwarded_for']);
        foreach ($l as $ip) {
            // Separate IP from port
            $ipa = explode(':', $ip);
            if ($ipa === false) {
                continue;
            }
            $ip = $ipa[0];
            array_push($ip_list, preg_replace('/\s+/', '', $ip));
        }
    }
    return $ip_list;
}

/**
 * Get the ip address of the client from REMOTE_ADDR
 * or from HTTP_X_FORWARDED_FOR if behind a proxy
 * @returns the client ip address
 */
function get_ip_address($cfg)
{
    $remote = $_SERVER['REMOTE_ADDR'];
    if (count($cfg['proxy_ip']) == 0 || !has_http_forwarded()) {
        return $remote;
    }

    $ip_list = get_ip_list_http_forwarded();
    if (count($ip_list) == 0) {
        return $remote;
    }

    foreach ($cfg['proxy_ip'] as $proxy_ip) {
        if ($remote != $proxy_ip) {
            continue;
        }
        // Take the last IP (the one which has been set by the defined proxy).
        return end($ip_list);
    }
    return $remote;
}

/**
 * Convert hexadecimal string to base64
 */
function hex_to_base64($hex)
{
    $b = '';
    foreach (str_split($hex, 2) as $pair) {
        $b .= chr(hexdec($pair));
    }
    return base64_encode($b);
}

/**
 * Replace markers in templates.
 *
 * Available markers have the scheme "###MARKERNAME###".
 *
 * @param $content string Template text with markers
 * @param $htmllinebreaks boolean Convert linebreaks to BR-Tags
 * @return Template with replaced markers
 */
function jirafeau_replace_markers($content, $htmllinebreaks = false)
{
    $patterns = array(
        '/###ORGANISATION###/',
        '/###CONTACTPERSON###/',
        '/###WEBROOT###/'
    );
    $replacements = array(
        $GLOBALS['cfg']['organisation'],
        $GLOBALS['cfg']['contactperson'],
        $GLOBALS['cfg']['web_root']
    );
    $content = preg_replace($patterns, $replacements, $content);

    if (true === $htmllinebreaks) {
        $content = nl2br($content);
    }

    return $content;
}

function jirafeau_escape($string)
{
    return htmlspecialchars($string, ENT_QUOTES);
}

function jirafeau_admin_session_start()
{
    $_SESSION['admin_auth'] = true;
    $_SESSION['admin_csrf'] = hash('sha256', uniqid(mt_rand(), true));
}

function jirafeau_session_end()
{
    $_SESSION = array();
    session_destroy();
}

function jirafeau_admin_session_logged()
{
    return isset($_SESSION['admin_auth']) &&
           isset($_SESSION['admin_csrf']) &&
           isset($_POST['admin_csrf']) &&
           $_SESSION['admin_auth'] === true &&
           $_SESSION['admin_csrf'] === $_POST['admin_csrf'];
}

function jirafeau_admin_csrf_field()
{
    return "<input type='hidden' name='admin_csrf' value='". $_SESSION['admin_csrf'] . "'/>";
}

function jirafeau_user_session_start()
{
    $_SESSION['user_auth'] = true;
}

function jirafeau_user_session_logged()
{
    return isset($_SESSION['user_auth']) &&
        $_SESSION['user_auth'] === true;
}

function jirafeau_dir_size($dir)
{
    $size = 0;
    foreach (glob(rtrim($dir, '/').'/*', GLOB_NOSORT) as $entry) {
        $size += is_file($entry) ? filesize($entry) : jirafeau_dir_size($entry);
    }
    return $size;
}

function jirafeau_export_cfg($cfg)
{
    $content = '<?php' . NL;
    $content .= '/* This file was generated by the install process. ' .
               'You can edit it. Please see config.original.php to understand the ' .
               'configuration items. */' . NL;
    $content .= '$cfg = ' . var_export($cfg, true) . ';';

    $fileWrite = file_put_contents(JIRAFEAU_CFG, $content);

    if (false === $fileWrite) {
        jirafeau_fatal_error(t('Can not write local configuration file'));
    }
}

function jirafeau_mkdir($path)
{
    return !(!file_exists($path) && !@mkdir($path, 0755));
}

/**
 * Returns true whether the path is writable or we manage to make it
 * so, which essentially is the same thing.
 * @param $path is the file or directory to be tested.
 * @return true if $path is writable.
 */
function jirafeau_is_writable($path)
{
    /* "@" gets rid of error messages. */
    return is_writable($path) || @chmod($path, 0777);
}

function jirafeau_check_var_dir($path)
{
    $mkdir_str1 = t('CANNOT_CREATE_DIR') . ':';
    $mkdir_str2 = t('MANUAL_CREATE');
    $write_str1 = t('DIR_NOT_W') . ':';
    $write_str2 = t('You should give the write permission to the web server on ' .
                    'this directory.');
    $solution_str = t('HERE_SOLUTION') . ':';

    if (!jirafeau_mkdir($path) || !jirafeau_is_writable($path)) {
        return array('has_error' => true,
                      'why' => $mkdir_str1 . '<br /><code>' .
                               $path . '</code><br />' . $solution_str .
                               '<br />' . $mkdir_str2);
    }

    foreach (array('files', 'links', 'async') as $subdir) {
        $subpath = $path.$subdir;

        if (!jirafeau_mkdir($subpath) || !jirafeau_is_writable($subpath)) {
            return array('has_error' => true,
                          'why' => $mkdir_str1 . '<br /><code>' .
                                   $subpath . '</code><br />' . $solution_str .
                                   '<br />' . $mkdir_str2);
        }
    }

    return array('has_error' => false, 'why' => '');
}

function jirafeau_add_ending_slash($path)
{
    return $path . ((substr($path, -1) == '/') ? '' : '/');
}

function jirafeau_default_web_root()
{
    $url_scheme = (isset($_SERVER['HTTPS'])) ? 'https://' : 'http://';
    return $url_scheme . $_SERVER['HTTP_HOST'] . str_replace('install.php', '', $_SERVER['REQUEST_URI']);
}

function jirafeau_get_download_stats($hash)
{
    $filename = VAR_LINKS . s2p("$hash") . $hash . '_download';

    if (!file_exists($filename)) {
        return array('count' => 0);
    }

    $c = file($filename);
    $data['count'] = trim($c[0]);
    $data['date'] = trim($c[1]);
    $data['ip'] = trim($c[2]);

    return $data;
}

function jirafeau_write_download_stats($hash, $ip)
{
    $data = jirafeau_get_download_stats($hash);
    $count = $data['count'];
    $count++;

    $filename = VAR_LINKS . s2p("$hash") . $hash . '_download';

    $handle = fopen($filename, 'w');
    fwrite($handle, $count . NL . time() . NL . $ip);
    fclose($handle);
}

function jirafeau_create_upload_finished_box($preview = true, $download_pass = null)
{
    ?>

    <div id="upload_finished">
    <p id="upload_finished_status"><?php echo t('FILE_UP') ?></p>

    <div id="upload_finished_download_page">
    <p>
        <a id="upload_link" href=""><?php echo t('DL_PAGE') ?></a>
        <a id="upload_link_email" href=""><img id="upload_image_email"/></a>
    </p><p>
        <code id=upload_link_text></code>
        <button id="upload_link_button">&#128203;</button>
    </p>
    </div>

    <?php if (!is_null($download_pass)) { ?>
    <div id="show_password">
    <p><?php echo t('PSW') ?></p>

    <div id="download_password">
    <p>
        <?php echo '<input id="output_key" value="' . $download_pass . '" readonly/>'?>
        <button id="password_copy_button">&#128203;</button>
    </p>
    </div>
    </div>
    <?php
    }?>


    <?php
    if ($preview == true) { ?>
    <div id="upload_finished_preview">
    <p>
        <a id="preview_link" href=""><?php echo t('VIEW_LINK') ?></a>
    </p><p>
        <code id=preview_link_text></code>
        <button id="preview_link_button">&#128203;</button>
    </p>
    </div>
    <?php
    }
    ?>

    <div id="upload_direct_download">
    <p>
        <a id="direct_link" href=""><?php echo t('DIRECT_DL') ?></a>
    </p><p>
        <code id=direct_link_text></code>
        <button id="direct_link_button">&#128203;</button>
    </p>
    </div>

    <div id="upload_delete">
    <p>
        <a id="delete_link" href=""><?php echo t('DELETE_LINK') ?></a>
    </p><p>
        <code id=delete_link_text></code>
        <button id="delete_link_button">&#128203;</button>
    </p>
    </div>

    <div id="upload_validity">
    <p><?php echo t('VALID_UNTIL'); ?>:</p>
    <p id="date"></p>
    </div>

    <p>
        <input type="button" id="upload_more_button" value="<?php echo jirafeau_t_or_default('UPLOAD_ANOTHER', 'Upload another'); ?>" onclick="reset_upload_form()" />
    </p>
</div>
<?php
}

function jirafeau_get_expiration_time_options()
{
    return array(
        array(
            'value' => 'minute',
            'label' => '1_MIN'
        ),
        array(
            'value' => 'hour',
            'label' => '1_H'
        ),
        array(
            'value' => 'day',
            'label' => '1_D'
        ),
        array(
            'value' => 'week',
            'label' => '1_W'
        ),
        array(
            'value' => 'fortnight',
            'label' => '2_W'
        ),
        array(
            'value' => 'month',
            'label' => '1_M'
        ),
        array(
            'value' => 'quarter',
            'label' => '1_Q'
        ),
        array(
            'value' => 'year',
            'label' => '1_Y'
        ),
        array(
            'value' => 'none',
            'label' => 'NONE'
        )
        );
}

/**
 *
 * creates the time selection field
 * @param mixed $cfg
 * @return void
 */
function jirafeau_create_selection_array($cfg)
{
    echo '<select name="time" id="select_time">';

    $expirationTimeOptions = jirafeau_get_expiration_time_options();

    foreach ($expirationTimeOptions as $expirationTimeOption) {
        $selected = ($expirationTimeOption['value'] === $cfg['availability_default']) ? 'selected="selected"' : '';
        if (true === $cfg['availabilities'][$expirationTimeOption['value']]) {
            echo '<option value="' . $expirationTimeOption['value'] . '" ' .
            $selected . '>' . t($expirationTimeOption['label']) . '</option>';
        }
    }

    echo '</select>';
}

function jirafeau_datestr_to_int($time_str)
{
    $time = time();
    switch ($time_str) {
        case 'minute':
            $time += JIRAFEAU_MINUTE;
            break;
        case 'hour':
            $time += JIRAFEAU_HOUR;
            break;
        case 'day':
            $time += JIRAFEAU_DAY;
            break;
        case 'week':
            $time += JIRAFEAU_WEEK;
            break;
        case 'fortnight':
            $time += JIRAFEAU_FORTNIGHT;
            break;
        case 'month':
            $time += JIRAFEAU_MONTH;
            break;
        case 'quarter':
            $time += JIRAFEAU_QUARTER;
            break;
        case 'year':
            $time += JIRAFEAU_YEAR;
            break;
        default:
            $time = JIRAFEAU_INFINITY;
            break;
    }
    return $time;
}




/**
 * links or copy a local file
 * TODO: boolean in config for linking
 * @param string $filepath
 * @param $one_time_download is the file a one time download?
 * @param $key if not empty, protect the file with this key
 * @param $time the time of validity of the file
 * @param $ip uploader's ip
 * @param $crypt boolean asking to crypt or not
 * @param $link_name_length size of the link name
 * @returns an array containing some information
 *   'error' => information on possible errors
 *   'link' => the link name of the uploaded file
 *   'delete_link' => the link code to delete file
 */
function jirafeau_copy_local_file($local_file_path, $one_time_download, $key, $time, $ip, $crypt, $link_name_length, $file_hash_method)
{
    if (!file_exists($local_file_path)) {
        return (array(
            'error' =>
              array('has_error' => true,
                     'why' => t('INTERNAL_ERROR_FILE_NOT_EXIST')),
            'link' => '',
            'delete_link' => ''));
    }
    if (
        // sanity check if file can be opened
        $file = fopen($local_file_path, 'r')
    ) {
        // close file pointer - it's not needed here
        fclose($file);
        $time_in_int = jirafeau_datestr_to_int($time);
        return jirafeau_add_file(
            jirafeau_create_file_array($local_file_path),
            $one_time_download,
            $key,
            $time_in_int,
            $ip,
            $crypt,
            $link_name_length,
            $file_hash_method,
            false
        );
    } else {
        return (array(
            'error' =>
              array('has_error' => true,
                     'why' => t('INTERNAL_ERROR_FP_OPEN_LOCAL')),
            'link' => '',
            'delete_link' => ''));
    }
}


function jirafeau_create_file_array($file_path)
{
    return [
        'type' => mime_content_type($file_path),
        'tmp_name' => $file_path,
        'name' => basename($file_path),
        'size' => filesize($file_path),
    ];
}
