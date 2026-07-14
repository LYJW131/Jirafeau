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

function template_js_preview_link()
{
    ?>
    if (!!document.getElementById('preview_link'))
    {
        document.getElementById('upload_finished_preview').style.display = 'none';
        var preview_link_href = use_shortlinks ? '' : 'f.php?h=';
        preview_link_href += reference;
        preview_link_href += use_shortlinks ? '?p=1' : '&p=1';
        if (crypt_key.length > 0)
        {
            preview_link_href += '&k=' + crypt_key;
        }

        // Test if content can be previewed
        if (typeof type === 'undefined' || type === null)
            type = '';
        var file_select = document.getElementById('file_select');
        if (type.length == 0 && file_select && file_select.files && file_select.files.length > 0)
            type = file_select.files[0].type;
        if ((type.startsWith('image/')
                || type.startsWith('audio')
                || type.startsWith('text/plain')
                || type.startsWith('video/'))
            && !type.includes('image/svg+xml'))
        {
            document.getElementById('preview_link').href = preview_link_href;
            document.getElementById('preview_link_text').innerHTML = web_root + preview_link_href;
            document.getElementById('upload_finished_preview').style.display = '';
        }
    } 
    <?php
}
function template_js_download_page()
{
    ?>
    // Download page
    var download_link_href = use_shortlinks ? '' : 'f.php?h=';
    download_link_href += reference;
    if (crypt_key.length > 0)
    {
        download_link_href += use_shortlinks ? '?k=' : '&k='
        download_link_href += crypt_key;
    }
    if (!!document.getElementById('upload_finished_download_page'))
    {
        document.getElementById('upload_link').href = download_link_href;
        document.getElementById('upload_link_text').innerHTML = web_root + download_link_href;
    }
    <?php
}
function template_js_email_link()
{
    ?>
    // Email link
    var b = encodeURIComponent("<?php echo t("DL"); ?> \"" + filename + "\":") + "%0D" + "%0A";
    b += encodeURIComponent(web_root + download_link_href) + "%0D" + "%0A";
    if (false == isEmpty(date))
    {
        b += "%0D" + "%0A" + encodeURIComponent("<?php echo t("VALID_UNTIL"); ?>: " + date.format('YYYY-MM-DD hh:mm (GMT O)')) + "%0D" + "%0A";
        document.getElementById('upload_link_email').href = "mailto:?body=" + b + "&subject=" + encodeURIComponent(filename);
    }
    <?php
}
function template_js_delete_link()
{
    ?>
    // Delete link
    var delete_link_href = use_shortlinks ? '' : 'f.php?h=';
    delete_link_href += reference;
    delete_link_href += use_shortlinks ? '?d=' : '&d=';
    delete_link_href += delete_code;
    document.getElementById('delete_link').href = delete_link_href;
    document.getElementById('delete_link_text').innerHTML = web_root + delete_link_href;
    <?php
}
function template_js_direct_download()
{
    ?>
    // Direct download link
    //var direct_download_link_href = 'f.php?h=' + reference + '&d=1';
    var direct_download_link_href = use_shortlinks ? '' : 'f.php?h=';
    direct_download_link_href += reference;
    direct_download_link_href += use_shortlinks ? '?d=1' : '&d=1';
    if (crypt_key.length > 0)
    {
        direct_download_link_href += '&k=' + crypt_key;
    }
    document.getElementById('direct_link').href = direct_download_link_href;
    document.getElementById('direct_link_text').innerHTML = web_root + direct_download_link_href;
    <?php
}
function template_js_date_function()
{
    ?>
    // Validity date
    if (isEmpty(date))
    {
        document.getElementById('date').style.display = 'none';
    }
    else {
        document.getElementById('date').innerHTML = 
        '<span class="datetime"' 
            + 'data-datetime="'
            + dateToUtcString(date) + ' (GMT"'
            + 'title="'
            + dateToUtcString(date) + ' (GMT)">'
            + date.format('YYYY-MM-DD hh:mm (GMT O)')
            + '</span>';
            document.getElementById('date').style.display = '';
    }
    <?php
}




header('Content-Type: text/javascript');
define('JIRAFEAU_ROOT', dirname(__FILE__) . '/../');

require(JIRAFEAU_ROOT . 'lib/settings.php');
require(JIRAFEAU_ROOT . 'lib/functions.php');
require(JIRAFEAU_ROOT . 'lib/lang.php');

?>
// @license magnet:?xt=urn:btih:0b31508aeb0634b347b8270c7bee4d411b5d4109&dn=agpl-3.0.txt AGPL-v3-or-Later
var web_root = "<?php echo $cfg['web_root']; ?>";
var use_shortlinks = <?php echo ($cfg['use_shortlinks'] === true) ? 'true' : 'false'; ?>;

var lang_array = <?php echo json_lang_generator(null); ?>;
var lang_array_fallback = <?php echo json_lang_generator("en"); ?>;

function translate (expr) {
    if (lang_array.hasOwnProperty(expr)) {
        var e = lang_array[expr];
        if (!isEmpty(e))
            return e;
    }
    if (lang_array_fallback.hasOwnProperty(expr)) {
        var e = lang_array_fallback[expr];
        if (!isEmpty(e))
            return e;
    }
    return "FIXME: " + expr;
}

function isEmpty(str) {
    return (!str || 0 === str.length);
}

// Extend date object with format method
Date.prototype.format = function(format) {
    format = format || 'YYYY-MM-DD hh:mm';

    var zeropad = function(number, length) {
        number = number.toString();
        length = length || 2;
        while(number.length < length)
            number = '0' + number;
        return number;
    },
    formats = {
        YYYY: this.getFullYear(),
        MM: zeropad(this.getMonth() + 1),
        DD: zeropad(this.getDate()),
        hh: zeropad(this.getHours()),
        mm: zeropad(this.getMinutes()),
        O: (function() {
            localDate = new Date;
            sign = (localDate.getTimezoneOffset() > 0) ? '-' : '+';
            offset = Math.abs(localDate.getTimezoneOffset());
            hours = zeropad(Math.floor(offset / 60));
            minutes = zeropad(offset % 60);
            return sign + hours + ":" + minutes;
        })()
    },
    pattern = '(' + Object.keys(formats).join(')|(') + ')';

    return format.replace(new RegExp(pattern, 'g'), function(match) {
        return formats[match];
    });
};

function dateFromUtcString(datestring) {
    // matches »YYYY-MM-DD hh:mm«
    var m = datestring.match(/(\d+)-(\d+)-(\d+)\s+(\d+):(\d+)/);
    return new Date(Date.UTC(+m[1], +m[2] - 1, +m[3], +m[4], +m[5], 0));
}

function dateFromUtcTimestamp(datetimestamp) {
    return new Date(parseInt(datetimestamp) * 1000)
}

function dateToUtcString(datelocal) {
    return new Date(
        datelocal.getUTCFullYear(),
        datelocal.getUTCMonth(),
        datelocal.getUTCDate(),
        datelocal.getUTCHours(),
        datelocal.getUTCMinutes(),
        datelocal.getUTCSeconds()
    ).format();
}

function dateToUtcTimestamp(datelocal) {
    return (Date.UTC(
        datelocal.getUTCFullYear(),
        datelocal.getUTCMonth(),
        datelocal.getUTCDate(),
        datelocal.getUTCHours(),
        datelocal.getUTCMinutes(),
        datelocal.getUTCSeconds()
    ) / 1000);
}

function convertAllDatetimeFields() {
    datefields = document.getElementsByClassName('datetime')
    for(var i=0; i<datefields.length; i++) {
        dateUTC = datefields[i].getAttribute('data-datetime');
        datefields[i].setAttribute('title', dateUTC + ' (GMT)');
        datefields[i].innerHTML = dateFromUtcString(dateUTC).format('YYYY-MM-DD hh:mm (GMT O)');
    }
}

// evil copy and paste from show_link - TODO refactor show link 
function show_link_from_php (file_name,file_type, reference, delete_code, crypt_key, date)
{
    // Upload finished
    document.getElementById('uploading').style.display = 'none';
    document.getElementById('upload').style.display = 'none';
    document.getElementById('upload_finished').style.display = '';
    if (document.getElementById('upload_more_button'))
        document.getElementById('upload_more_button').style.display = last_upload_was_folder ? 'none' : '';
    document.title = "100% - " + <?php echo json_encode(empty($cfg['title']) ? 'Jirafeau' : $cfg['title']); ?>;

    <?php template_js_download_page(); ?>

    var filename = file_name;
    var type = file_type;
    <?php template_js_email_link(); ?>
    <?php template_js_delete_link(); ?>
    <?php template_js_date_function(); ?>
    <?php template_js_preview_link(); ?>
    <?php template_js_direct_download();?>

    // Hide preview and direct download link if password is set
    if (document.getElementById('input_key').value.length > 0)
    {
        if (!!document.getElementById('preview_link'))
            document.getElementById('upload_finished_preview').style.display = 'none';
        document.getElementById('upload_direct_download').style.display = 'none';
    }
}



function show_link (reference, delete_code, crypt_key, date)
{
    var file = selected_upload_files.length > 0 ? selected_upload_files[0] : document.getElementById('file_select').files[0];
    show_link_from_php(file.name, file.type, reference, delete_code, crypt_key, date);
}

function show_upload_progression (percentage, speed, time_left)
{
    document.getElementById('uploaded_percentage').innerHTML = percentage;
    document.getElementById('uploaded_speed').innerHTML = speed;
    document.getElementById('uploaded_time').innerHTML = time_left;
    document.title = percentage + " - " + <?php echo json_encode(empty($cfg['title']) ? 'Jirafeau' : $cfg['title']); ?>;
}

function hide_upload_progression ()
{
    document.getElementById('uploaded_percentage').style.display = 'none';
    document.getElementById('uploaded_speed').style.display = 'none';
    document.getElementById('uploaded_time').style.display = 'none';
    document.title = <?php echo json_encode(empty($cfg['title']) ? 'Jirafeau' : $cfg['title']); ?>;
}

function upload_progress (e)
{
    if (e == undefined || e == null || !e.lengthComputable)
        return;

    // Init time estimation if needed
    if (upload_time_estimation_total_size == 0)
        upload_time_estimation_total_size = e.total;

    // Compute percentage
    var p = Math.round (e.loaded * 100 / e.total);
    var p_str = ' ';
    if (p != 100)
        p_str = p.toString() + '%';
    // Update estimation speed
    upload_time_estimation_add(e.loaded);
    // Get speed string
    var speed_str = upload_time_estimation_speed_string();
    speed_str = upload_speed_refresh_limiter(speed_str);
    // Get time string
    var time_str = chrono_update(upload_time_estimation_time());

    show_upload_progression (p_str, speed_str, time_str);
}

var selected_upload_files = [];
var selected_upload_directories = [];
var selected_upload_source = '';
var last_upload_was_folder = false;

function upload_has_selected_file()
{
    return selected_upload_files.length > 0 || selected_upload_directories.length > 0;
}

function selected_files_total_size()
{
    var size = 0;
    for (var i = 0; i < selected_upload_files.length; i++)
        size += selected_upload_files[i].size;
    return size;
}

function selected_file_entry_name(file)
{
    if (file.jirafeauRelativePath && file.jirafeauRelativePath.length > 0)
        return file.jirafeauRelativePath;
    return file.webkitRelativePath && file.webkitRelativePath.length > 0 ? file.webkitRelativePath : file.name;
}

function selected_files_require_zip()
{
    if (selected_upload_directories.length > 0)
        return true;
    if (selected_upload_files.length > 1)
        return true;
    if (selected_upload_files.length === 1 && selected_file_entry_name(selected_upload_files[0]) != selected_upload_files[0].name)
        return true;
    return false;
}

function file_selection_key(file)
{
    return [selected_file_entry_name(file), file.size, file.lastModified, file.type].join(':');
}

function directories_from_files(files)
{
    var directories = [];
    var seen = {};
    for (var i = 0; i < files.length; i++)
    {
        var parts = selected_file_entry_name(files[i]).split('/');
        parts.pop();
        var path = '';
        for (var j = 0; j < parts.length; j++)
        {
            if (parts[j].length === 0)
                continue;
            path += parts[j] + '/';
            if (!seen[path])
            {
                directories.push(path);
                seen[path] = true;
            }
        }
    }
    return directories;
}

function human_file_size(size)
{
    if (size >= 1024 * 1024)
        return (Math.round(size / 1024 / 102.4) / 10).toString() + ' MB';
    if (size >= 1024)
        return (Math.round(size / 102.4) / 10).toString() + ' KB';
    return size.toString() + ' B';
}

function refresh_selected_files_ui()
{
    var summary = document.getElementById('file_selection_summary');
    var list = document.getElementById('file_selection_list');
    var clear = document.getElementById('clear_file_selection');
    var pickers = document.querySelector('.upload-picker-icons');
    var file_picker = document.querySelector('.upload-picker-file');
    var folder_picker = document.querySelector('.upload-picker-folder');
    var has_selection = upload_has_selected_file();
    var folder_selected = has_selection && selected_upload_source === 'folder';
    if (pickers)
    {
        pickers.style.display = folder_selected ? 'none' : '';
        pickers.style.gridTemplateColumns = has_selection ? 'minmax(0, 1fr)' : '';
    }
    if (file_picker)
        file_picker.style.display = folder_selected ? 'none' : '';
    if (folder_picker)
        folder_picker.style.display = has_selection ? 'none' : '';
    if (!summary || !list || !clear)
        return;

    list.innerHTML = '';
    if (!upload_has_selected_file())
    {
        summary.innerHTML = '';
        clear.style.display = 'none';
        return;
    }

    summary.innerHTML = translate('SELECTED_FILES') + ': ' + selected_upload_files.length.toString()
        + ' (' + human_file_size(selected_files_total_size()) + ')'
        + ' · ' + translate('SELECTED_FOLDERS') + ': ' + selected_upload_directories.length.toString();
    for (var i = 0; i < selected_upload_files.length; i++)
    {
        var item = document.createElement('li');
        var file_label = document.createElement('span');
        file_label.textContent = selected_file_entry_name(selected_upload_files[i]) + ' — ' + human_file_size(selected_upload_files[i].size);
        var remove_button = document.createElement('button');
        remove_button.type = 'button';
        remove_button.className = 'file-selection-remove';
        remove_button.setAttribute('data-file-index', i);
        remove_button.textContent = '×';
        remove_button.addEventListener('click', function() {
            remove_selected_file(parseInt(this.getAttribute('data-file-index')));
        });
        item.appendChild(file_label);
        item.appendChild(remove_button);
        list.appendChild(item);
    }
    clear.style.display = '';
}

function remove_selected_file(index)
{
    if (index < 0 || index >= selected_upload_files.length)
        return;
    selected_upload_files.splice(index, 1);
    if (!upload_has_selected_file())
        selected_upload_source = '';
    refresh_selected_files_ui();
    update_upload_options_visibility();
}

function clear_selected_files()
{
    selected_upload_files = [];
    selected_upload_directories = [];
    selected_upload_source = '';
    document.getElementById('file_select').value = '';
    document.getElementById('folder_select').value = '';
    refresh_selected_files_ui();
    update_upload_options_visibility();
}

function upload_has_remote_url()
{
    var url_input = document.getElementById('url_select');
    return url_input && url_input.value.trim().length > 0;
}

function upload_current_mode()
{
    var upload = document.getElementById('upload');
    return upload && upload.getAttribute('data-upload-mode') === 'url' ? 'url' : 'file';
}

function update_upload_options_visibility()
{
    var mode = upload_current_mode();
    var is_ready = mode === 'url' ? upload_has_remote_url() : upload_has_selected_file();
    var upload = document.getElementById('upload');

    if (is_ready)
    {
        upload.classList.add('upload-ready');
        if (mode === 'file')
            upload.classList.add('file-selected');
        else
            upload.classList.remove('file-selected');
        document.getElementById('options').style.display = 'block';
        document.getElementById('send').style.display = 'block';
        document.getElementById('error_pop').style.display = 'none';
        document.getElementById('send').focus();
    }
    else
    {
        upload.classList.remove('upload-ready');
        upload.classList.remove('file-selected');
        document.getElementById('options').style.display = 'none';
        document.getElementById('send').style.display = 'none';
    }
}

function select_upload_mode(mode)
{
    if (mode !== 'url')
        mode = 'file';

    var upload = document.getElementById('upload');
    upload.setAttribute('data-upload-mode', mode);
    upload.classList.toggle('upload-mode-file', mode === 'file');
    upload.classList.toggle('upload-mode-url', mode === 'url');

    document.getElementById('upload_tab_file').classList.toggle('active', mode === 'file');
    document.getElementById('upload_tab_file').setAttribute('aria-selected', mode === 'file' ? 'true' : 'false');
    document.getElementById('upload_tab_url').classList.toggle('active', mode === 'url');
    document.getElementById('upload_tab_url').setAttribute('aria-selected', mode === 'url' ? 'true' : 'false');

    document.getElementById('upload_panel_file').classList.toggle('active', mode === 'file');
    document.getElementById('upload_panel_url').classList.toggle('active', mode === 'url');

    var legend = document.getElementById('upload_legend');
    if (legend)
        legend.innerHTML = mode === 'url' ? legend.getAttribute('data-url-label') : legend.getAttribute('data-file-label');

    if (mode === 'file')
        document.getElementById('url_select').value = '';
    else
    {
        selected_upload_files = [];
        selected_upload_directories = [];
        selected_upload_source = '';
        document.getElementById('file_select').value = '';
        document.getElementById('folder_select').value = '';
        refresh_selected_files_ui();
    }

    update_upload_options_visibility();
}

function reset_upload_form()
{
    var form = document.getElementById('upload-form');
    if (form)
        form.reset();
    selected_upload_files = [];
    selected_upload_directories = [];
    selected_upload_source = '';
    refresh_selected_files_ui();

    document.getElementById('upload_finished').style.display = 'none';
    document.getElementById('uploading').style.display = 'none';
    document.getElementById('error_pop').style.display = 'none';
    document.getElementById('upload').style.display = '';

    document.getElementById('uploaded_percentage').style.display = '';
    document.getElementById('uploaded_speed').style.display = '';
    document.getElementById('uploaded_time').style.display = '';
    document.getElementById('uploaded_percentage').innerHTML = '';
    document.getElementById('uploaded_speed').innerHTML = '';
    document.getElementById('uploaded_time').innerHTML = '';

    if (!!document.getElementById('upload_finished_preview'))
        document.getElementById('upload_finished_preview').style.display = 'none';
    document.getElementById('upload_direct_download').style.display = '';
    document.getElementById('upload_finished_download_page').style.display = '';
    document.getElementById('upload_validity').style.display = '';

    select_upload_mode('file');
    document.title = <?php echo json_encode(empty($cfg['title']) ? 'Jirafeau' : $cfg['title']); ?>;
}

function show_upload_options()
{
    update_upload_options_visibility();
}

function hide_upload_options_if_empty()
{
    update_upload_options_visibility();
}

function add_files_to_selection(files, max_size, error_str, source, replace_selection, directories)
{
    source = source || 'file';

    if (upload_has_selected_file()
        && (selected_upload_source === 'folder' || source === 'folder'))
    {
        pop_failure(translate('ONLY_ONE_FOLDER'));
        return false;
    }

    replace_selection = replace_selection || source === 'folder';
    var selected_files = replace_selection ? [] : selected_upload_files.slice();
    var selected_directories = replace_selection ? [] : selected_upload_directories.slice();
    if (source === 'folder')
        selected_directories = directories || directories_from_files(files);
    var selected_keys = {};
    for (var i = 0; i < selected_files.length; i++)
        selected_keys[file_selection_key(selected_files[i])] = true;

    for (var i = 0; i < files.length; i++)
    {
        var key = file_selection_key(files[i]);
        if (!selected_keys[key])
        {
            selected_files.push(files[i]);
            selected_keys[key] = true;
        }
    }

    var selected_size = 0;
    for (var i = 0; i < selected_files.length; i++)
        selected_size += selected_files[i].size;

    if (max_size > 0 && selected_size > max_size * 1024 * 1024)
    {
        /* The committed selection is left unchanged (the oversized file is
           rejected), so its options/send visibility is already correct. Do
           NOT call update_upload_options_visibility() here: when a prior valid
           selection exists it would immediately hide the size error we just
           showed, silently dropping the rejected file. */
        pop_failure(error_str);
        refresh_selected_files_ui();
        return false;
    }
    else
    {
        selected_upload_files = selected_files;
        selected_upload_directories = selected_directories;
        selected_upload_source = source;
        refresh_selected_files_ui();
        show_upload_options();
        return true;
    }
}

function collect_directory_handle_files(directory_handle, path)
{
    var directory_path = path + directory_handle.name + '/';
    var result = { files: [], directories: [directory_path] };
    return (async function() {
        for await (var child of directory_handle.values())
        {
            if (child.kind === 'file')
            {
                var file = await child.getFile();
                file.jirafeauRelativePath = directory_path + file.name;
                result.files.push(file);
            }
            else if (child.kind === 'directory')
            {
                var child_result = await collect_directory_handle_files(child, directory_path);
                result.files = result.files.concat(child_result.files);
                result.directories = result.directories.concat(child_result.directories);
            }
        }
        return result;
    })();
}

function select_upload_folder(max_size, error_str)
{
    if (upload_has_selected_file())
    {
        pop_failure(translate('ONLY_ONE_FOLDER'));
        return;
    }
    if (!window.showDirectoryPicker)
    {
        document.getElementById('folder_select').click();
        return;
    }

    window.showDirectoryPicker().then(function(directory_handle) {
        return collect_directory_handle_files(directory_handle, '');
    }).then(function(result) {
        add_files_to_selection(result.files, max_size, error_str, 'folder', true, result.directories);
    }).catch(function(error) {
        if (error && error.name === 'AbortError')
            return;
        pop_failure('Error: cannot read selected folder: ' + error);
    });
}

function control_selected_file_size(max_size, error_str, input_id)
{
    var input = document.getElementById(input_id || 'file_select');
    var source = (input_id === 'folder_select') ? 'folder' : 'file';
    if (source === 'folder' && input.webkitEntries && input.webkitEntries.length > 0)
    {
        var entry_promises = Array.prototype.slice.call(input.webkitEntries).map(function(entry) {
            return collect_drag_entry_files(entry, '');
        });
        Promise.all(entry_promises).then(function(entry_groups) {
            var result = { files: [], directories: [] };
            for (var i = 0; i < entry_groups.length; i++)
            {
                result.files = result.files.concat(entry_groups[i].files);
                result.directories = result.directories.concat(entry_groups[i].directories);
            }
            add_files_to_selection(result.files, max_size, error_str, 'folder', true, result.directories);
        }).catch(function(error) {
            pop_failure('Error: cannot read selected folder: ' + error);
        }).then(function() {
            input.value = '';
        });
        return;
    }
    add_files_to_selection(input.files, max_size, error_str, source, source === 'folder');
    input.value = '';
}

function upload_drag_over(event)
{
    if (upload_current_mode() !== 'file')
        return;
    event.preventDefault();
    if (selected_upload_source === 'folder' && upload_has_selected_file())
        return;
    document.getElementById('upload').classList.add('upload-drag-over');
}

function upload_drag_leave(event)
{
    if (upload_current_mode() !== 'file')
        return;
    event.preventDefault();
    document.getElementById('upload').classList.remove('upload-drag-over');
}

function read_all_drag_directory_entries(reader)
{
    return new Promise(function(resolve, reject) {
        var entries = [];
        var read_batch = function() {
            reader.readEntries(function(batch) {
                if (batch.length === 0) {
                    resolve(entries);
                    return;
                }
                entries = entries.concat(Array.prototype.slice.call(batch));
                read_batch();
            }, reject);
        };
        read_batch();
    });
}

function collect_drag_entry_files(entry, path)
{
    return new Promise(function(resolve, reject) {
        if (entry.isFile) {
            entry.file(function(file) {
                file.jirafeauRelativePath = path + file.name;
                resolve({ files: [file], directories: [] });
            }, reject);
            return;
        }

        if (entry.isDirectory) {
            var directory_path = path + entry.name + '/';
            read_all_drag_directory_entries(entry.createReader()).then(function(entries) {
                return Promise.all(entries.map(function(child) {
                    return collect_drag_entry_files(child, directory_path);
                }));
            }).then(function(file_groups) {
                var result = { files: [], directories: [directory_path] };
                for (var i = 0; i < file_groups.length; i++)
                {
                    result.files = result.files.concat(file_groups[i].files);
                    result.directories = result.directories.concat(file_groups[i].directories);
                }
                resolve(result);
            }).catch(reject);
            return;
        }

        resolve({ files: [], directories: [] });
    });
}

function upload_drop_files(event, max_size, error_str)
{
    if (upload_current_mode() !== 'file')
        return;
    event.preventDefault();
    document.getElementById('upload').classList.remove('upload-drag-over');
    if (!event.dataTransfer)
        return;
    if (selected_upload_source === 'folder' && upload_has_selected_file())
    {
        pop_failure(translate('ONLY_ONE_FOLDER'));
        return;
    }

    if (event.dataTransfer.items && event.dataTransfer.items.length > 0 && event.dataTransfer.items[0].webkitGetAsEntry)
    {
        var entry_promises = [];
        var directory_count = 0;
        var entry_count = 0;
        for (var i = 0; i < event.dataTransfer.items.length; i++)
        {
            var entry = event.dataTransfer.items[i].webkitGetAsEntry();
            if (entry)
            {
                entry_count++;
                if (entry.isDirectory)
                    directory_count++;
                entry_promises.push(collect_drag_entry_files(entry, ''));
            }
        }
        if (directory_count > 1 || (directory_count === 1 && entry_count > 1))
        {
            pop_failure(translate('ONLY_ONE_FOLDER'));
            return;
        }
        Promise.all(entry_promises).then(function(file_groups) {
            var result = { files: [], directories: [] };
            for (var i = 0; i < file_groups.length; i++)
            {
                result.files = result.files.concat(file_groups[i].files);
                result.directories = result.directories.concat(file_groups[i].directories);
            }
            if (result.files.length > 0 || result.directories.length > 0)
                add_files_to_selection(result.files, max_size, error_str, directory_count === 1 ? 'folder' : 'file', directory_count === 1, result.directories);
        }).catch(function(error) {
            pop_failure('Error: cannot read dropped folder: ' + error);
        });
        return;
    }

    if (event.dataTransfer.files && event.dataTransfer.files.length > 0)
        add_files_to_selection(event.dataTransfer.files, max_size, error_str, 'file', false);
}

function control_remote_url_field()
{
    update_upload_options_visibility();
}

function XHRErrorHandler(e)
{
    var text = "${e.type}: ${e.loaded} bytes transferred"
    console.log(text)
}

function pop_failure (e)
{
    var text = "<p>An error occured";
    if (typeof e !== 'undefined')
        text += ": " + e;
    text += "</p>";
    document.getElementById('error_pop').innerHTML = e;

    document.getElementById('uploading').style.display = 'none';
    document.getElementById('error_pop').style.display = '';
    document.getElementById('upload').style.display = '';
    document.getElementById('send').style.display = '';
}

function parse_upload_response (response_text)
{
    if (/^\s*(Error|Warning|Notice|Fatal error|<br)/i.test(response_text))
    {
        pop_failure (response_text);
        return null;
    }

    var res = response_text.split ("\n");
    if (!res[0] || !/^[0-9a-zA-Z_-]+$/.test(res[0]))
    {
        pop_failure ('Error: invalid server response: ' + response_text);
        return null;
    }

    return res;
}

function add_time_string_to_date(d, time)
{
    if(typeof(d) != 'object' || !(d instanceof Date))
    {
        return false;
    }

    if (time == 'minute')
    {
        d.setSeconds (d.getSeconds() + 60);
        return true;
    }
    if (time == 'hour')
    {
        d.setSeconds (d.getSeconds() + 3600);
        return true;
    }
    if (time == 'day')
    {
        d.setSeconds (d.getSeconds() + 86400);
        return true;
    }
    if (time == 'week')
    {
        d.setSeconds (d.getSeconds() + 604800);
        return true;
    }
    if (time == 'fortnight')
    {
        d.setSeconds (d.getSeconds() + 1209600);
        return true;
    }
    if (time == 'month')
    {
		d.setSeconds (d.getSeconds() + 2592000);
        return true;
    }
    if (time == 'quarter')
    {
		d.setSeconds (d.getSeconds() + 7776000);
        return true;
    }
    if (time == 'year')
    {
		d.setSeconds (d.getSeconds() + 31536000);
        return true;
    }
    return false;
}

function classic_upload (file, time, password, one_time)
{
    // Delay time estimation init as we can't have file size
    upload_time_estimation_init(0);

    var req = new XMLHttpRequest ();
    req.upload.addEventListener ("progress", upload_progress, false);
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onload = function ()
    {
        if (req.status === 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            var expiryDate = '';
            if (time != 'none')
            {
                // convert time (local time + selected expiry date)
                var localDatetime = new Date();
                if(!add_time_string_to_date(localDatetime, time))
                {
                    pop_failure ('Error: Date can not be parsed');
                    return;
                }
                expiryDate = localDatetime;
            }

            show_link (res[0], res[1], res[2], expiryDate);
        }
        else
        {
            pop_failure ("<?php echo t("ERR_OCC"); ?>");
        }
    }
    req.open ("POST", 'script.php' , true);

    var form = new FormData();
    form.append ("file", file);
    if (time)
        form.append ("time", time);
    if (password)
        form.append ("key", password);
    if (one_time)
        form.append ("one_time_download", '1');
    req.send (form);
}

var zip_async_files;
var zip_async_directories;
var zip_async_ref = '';
var zip_async_max_size = 0;
var zip_async_time;
var zip_async_file_index = 0;
var zip_async_file_offset = 0;
var zip_async_uploaded = 0;
var zip_async_total_size = 0;
var zip_async_last_code;
var zip_async_transfering = 0;
var zip_async_retry_count = 0;
var zip_async_max_retries = 5;

function zip_upload (max_size, files, directories, time, password, one_time)
{
    zip_async_files = files;
    zip_async_directories = directories || [];
    zip_async_ref = '';
    zip_async_max_size = max_size;
    zip_async_time = time;
    zip_async_file_index = 0;
    zip_async_file_offset = 0;
    zip_async_uploaded = 0;
    zip_async_retry_count = 0;
    zip_async_total_size = 0;
    for (var i = 0; i < files.length; i++)
        zip_async_total_size += files[i].size;
    upload_time_estimation_init(zip_async_total_size);

    var req = new XMLHttpRequest ();
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4 && req.status == 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            zip_async_ref = res[0];
            zip_async_push (res[1]);
        }
    }
    req.open ("POST", 'script.php?init_zip_async' , true);

    var form = new FormData();
    for (var i = 0; i < files.length; i++)
    {
        form.append ("filenames[]", selected_file_entry_name(files[i]));
        form.append ("filesizes[]", files[i].size);
    }
    for (var i = 0; i < zip_async_directories.length; i++)
        form.append ("directories[]", zip_async_directories[i]);
    if (time)
        form.append ("time", time);
    if (password)
        form.append ("key", password);
    if (one_time)
        form.append ("one_time_download", '1');
    req.send (form);
}

function zip_async_progress (e)
{
    if (e == undefined || e == null || !e.lengthComputable && zip_async_total_size != 0)
        return;

    var p = Math.round ((zip_async_uploaded + e.loaded) * 100 / zip_async_total_size);
    var p_str = ' ';
    if (p != 100)
        p_str = p.toString() + '%';
    upload_time_estimation_add(zip_async_uploaded + e.loaded);
    var speed_str = upload_speed_refresh_limiter(upload_time_estimation_speed_string());
    var time_str = chrono_update(upload_time_estimation_time());

    show_upload_progression (p_str, speed_str, time_str);
}

function zip_async_push (code)
{
    zip_async_last_code = code;

    while (zip_async_file_index < zip_async_files.length &&
           zip_async_file_offset == zip_async_files[zip_async_file_index].size)
    {
        zip_async_file_index++;
        zip_async_file_offset = 0;
    }

    if (zip_async_file_index >= zip_async_files.length)
    {
        hide_upload_progression ();
        zip_async_end (code);
        return;
    }

    var file = zip_async_files[zip_async_file_index];
    var start = zip_async_file_offset;
    var end = start + zip_async_max_size;
    if (end >= file.size)
        end = file.size;
    var blob = file.slice (start, end);
    zip_async_transfering = end;

    var req = new XMLHttpRequest ();
    req.upload.addEventListener ("progress", zip_async_progress, false);
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4)
        {
            if (req.status == 200)
            {
                var response_text = req.responseText;
                if (response_text === "Error 23")
                {
                    if (zip_async_retry_count >= zip_async_max_retries)
                    {
                        pop_failure ("<?php echo t("ERR_OCC"); ?>");
                        return;
                    }
                    zip_async_retry_count++;
                    zip_async_max_size = Math.max(1, parseInt (zip_async_max_size * 0.5));
                    zip_async_push (zip_async_last_code);
                    return;
                }
                if (response_text === "Error 24")
                {
                    // Transient server-side I/O error: the transfer is intact,
                    // retry the same chunk with the same (un-rotated) code.
                    if (zip_async_retry_count >= zip_async_max_retries)
                    {
                        pop_failure ("<?php echo t("ERR_OCC"); ?>");
                        return;
                    }
                    zip_async_retry_count++;
                    zip_async_push (zip_async_last_code);
                    return;
                }
                var res = parse_upload_response (response_text);
                if (res === null)
                    return;

                zip_async_retry_count = 0;
                zip_async_uploaded += zip_async_transfering - zip_async_file_offset;
                zip_async_file_offset = zip_async_transfering;
                zip_async_push (res[0]);
                return;
            }
            else
            {
                if (zip_async_retry_count >= zip_async_max_retries)
                {
                    pop_failure ("<?php echo t("ERR_OCC"); ?>");
                    return;
                }
                zip_async_retry_count++;
                zip_async_max_size = Math.max(1, parseInt (zip_async_max_size * 0.5));
                zip_async_push (zip_async_last_code);
                return;
            }
        }
    }
    req.open ("POST", 'script.php?push_zip_async' , true);

    var form = new FormData();
    form.append ("ref", zip_async_ref);
    form.append ("file_index", zip_async_file_index);
    form.append ("data", blob);
    form.append ("code", code);
    req.send (form);
}

function zip_async_end (code)
{
    var req = new XMLHttpRequest ();
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4 && req.status == 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            var expiryDate = '';
            if (zip_async_time != 'none')
            {
                var localDatetime = new Date();
                if(!add_time_string_to_date(localDatetime, zip_async_time))
                {
                    pop_failure ('Error: Date can not be parsed');
                    return;
                }
                expiryDate = localDatetime;
            }

            var file_name = res.length > 3 ? decodeURIComponent(res[3]) : 'files.zip';
            var file_type = res.length > 4 ? decodeURIComponent(res[4]) : 'application/zip';
            show_link_from_php (file_name, file_type, res[0], res[1], res[2], expiryDate);
        }
    }
    req.open ("POST", 'script.php?end_zip_async' , true);

    var form = new FormData();
    form.append ("ref", zip_async_ref);
    form.append ("code", code);
    req.send (form);
}

function remote_url_import (url, time, password, one_time)
{
    var req = new XMLHttpRequest ();
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onload = function ()
    {
        if (req.status === 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            var expiryDate = '';
            if (time != 'none')
            {
                // convert time (local time + selected expiry date)
                var localDatetime = new Date();
                if(!add_time_string_to_date(localDatetime, time))
                {
                    pop_failure ('Error: Date can not be parsed');
                    return;
                }
                expiryDate = localDatetime;
            }

            var file_name = res.length > 3 ? decodeURIComponent(res[3]) : 'remote-file';
            var file_type = res.length > 4 ? decodeURIComponent(res[4]) : '';
            show_link_from_php (file_name, file_type, res[0], res[1], res[2], expiryDate);
            /* Remember what is needed to correct the provisional name once the
               server-side download resolves the authoritative file name. */
            remote_import_reference = res[0];
            remote_import_crypt_key = res[2];
            remote_import_date = expiryDate;
            document.getElementById('upload_finished_status').textContent = translate('REMOTE_IMPORT_PENDING');
            remote_url_import_run(res[0], res[5]);
        }
        else
        {
            pop_failure ("<?php echo t("ERR_OCC"); ?>");
        }
    }
    req.open ("POST", 'script.php?import_url' , true);

    var form = new FormData();
    form.append ("url", url);
    if (time)
        form.append ("time", time);
    if (password)
        form.append ("key", password);
    if (one_time)
        form.append ("one_time_download", '1');
    req.send (form);
}

var remote_import_reference = '';
var remote_import_crypt_key = '';
var remote_import_date = '';

/* Rebuild the "email link" mailto with the authoritative file name once the
   remote download resolves it (the name shown at init is only a guess from the
   URL and can differ from the server's Content-Disposition name). */
function remote_import_update_email_link (filename)
{
    var email_link = document.getElementById('upload_link_email');
    if (!email_link || isEmpty(remote_import_date))
        return;

    var download_link_href = use_shortlinks ? '' : 'f.php?h=';
    download_link_href += remote_import_reference;
    if (remote_import_crypt_key.length > 0)
    {
        download_link_href += use_shortlinks ? '?k=' : '&k=';
        download_link_href += remote_import_crypt_key;
    }

    var b = encodeURIComponent(translate('DL') + " \"" + filename + "\":") + "%0D" + "%0A";
    b += encodeURIComponent(web_root + download_link_href) + "%0D" + "%0A";
    b += "%0D" + "%0A" + encodeURIComponent(translate('VALID_UNTIL') + ": " + remote_import_date.format('YYYY-MM-DD hh:mm (GMT O)')) + "%0D" + "%0A";
    email_link.href = "mailto:?body=" + b + "&subject=" + encodeURIComponent(filename);
}

function remote_url_import_run(reference, code)
{
    var req = new XMLHttpRequest ();
    req.onload = function ()
    {
        var status = document.getElementById('upload_finished_status');
        var lines = req.responseText.split("\n");
        if (req.status === 200 && lines[0].trim() === 'OK')
        {
            if (lines.length > 1 && lines[1].length > 0)
                remote_import_update_email_link(decodeURIComponent(lines[1]));
            status.textContent = translate('REMOTE_IMPORT_READY');
        }
        else
            status.textContent = translate('REMOTE_IMPORT_FAILED') + ': ' + req.responseText;
    }
    req.addEventListener ('error', function () {
        document.getElementById('upload_finished_status').textContent = translate('REMOTE_IMPORT_CONTINUES');
    }, false);
    req.open ('POST', 'script.php?run_import_url', true);

    var form = new FormData();
    form.append ('ref', reference);
    form.append ('code', code);
    req.send (form);
}

function check_html5_file_api ()
{
<?php
    if (isset($cfg['debug_enforce_classic_upload']) && $cfg['debug_enforce_classic_upload']) { ?>
    // Enforce classic upload is enabled through config!
    return false;
<?php
    }
?>
    return window.File && window.FileReader && window.FileList && window.Blob;
}

var async_global_transfered = 0;
var async_global_file;
var async_global_ref = '';
var async_global_max_size = 0;
var async_global_time;
var async_global_transfering = 0;
var async_global_last_code;

function async_upload_start (max_size, file, time, password, one_time)
{
    async_global_transfered = 0;
    async_global_file = file;
    async_global_max_size = max_size;
    async_global_time = time;

    var req = new XMLHttpRequest ();
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4 && req.status == 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            async_global_ref = res[0];
            var code = res[1];
            async_upload_push (code);
        }
    }
    req.open ("POST", 'script.php?init_async' , true);

    var form = new FormData();
    form.append ("filename", async_global_file.name);
    form.append ("type", async_global_file.type);
    if (time)
        form.append ("time", time);
    if (password)
        form.append ("key", password);
    if (one_time)
        form.append ("one_time_download", '1');

    // Start time estimation
    upload_time_estimation_init(async_global_file.size);

    req.send (form);
}

function async_upload_progress (e)
{
    if (e == undefined || e == null || !e.lengthComputable && async_global_file.size != 0)
        return;

    // Compute percentage
    var p = Math.round ((e.loaded + async_global_transfered) * 100 / (async_global_file.size));
    var p_str = ' ';
    if (p != 100)
        p_str = p.toString() + '%';
    // Update estimation speed
    upload_time_estimation_add(e.loaded + async_global_transfered);
    // Get speed string
    var speed_str = upload_time_estimation_speed_string();
    speed_str = upload_speed_refresh_limiter(speed_str);
    // Get time string
    var time_str = chrono_update(upload_time_estimation_time());

    show_upload_progression (p_str, speed_str, time_str);
}

function async_upload_push (code)
{
    async_global_last_code = code;
    if (async_global_transfered == async_global_file.size)
    {
        hide_upload_progression ();
        async_upload_end (code);
        return;
    }
    var req = new XMLHttpRequest ();
    req.upload.addEventListener ("progress", async_upload_progress, false);
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4)
        {
            if (req.status == 200)
            {
                var response_text = req.responseText;

                // This error may be triggered when Jirafeau does not receive any file in POST.
                // This may be due to bad php configuration where post_max_size is too low
                // comparing to upload_max_filesize. Let's retry with lower file size.
                if (response_text === "Error 23")
                {
                    async_global_max_size = Math.max(1, async_global_max_size - 500);
                    async_upload_push (async_global_last_code);
                    return;
                }
                var res = parse_upload_response (response_text);
                if (res === null)
                    return;

                var code = res[0]
                async_global_transfered = async_global_transfering;
                async_upload_push (code);
                return;
            }
            else
            {
                // lower async_global_max_size and retry
                // This can occurs in several cases:
                // - Request Entity Too Large (413) due to server bad configuration relative to PHP configuration
                // - Server Error (500) which can happen when PHP's `max_execution_time` is too low comparared to sent size
                async_global_max_size = Math.max(1, parseInt (async_global_max_size * 0.5));
                async_upload_push (async_global_last_code);
                return;
            }
        }
    }
    req.open ("POST", 'script.php?push_async' , true);

    var start = async_global_transfered;
    var end = start + async_global_max_size;
    if (end >= async_global_file.size)
        end = async_global_file.size;
    var blob = async_global_file.slice (start, end);
    async_global_transfering = end;

    var form = new FormData();
    form.append ("ref", async_global_ref);
    form.append ("data", blob);
    form.append ("code", code);
    req.send (form);
}

function async_upload_end (code)
{
    var req = new XMLHttpRequest ();
    req.addEventListener ("error", XHRErrorHandler, false);
    req.addEventListener ("abort", XHRErrorHandler, false);
    req.onreadystatechange = function ()
    {
        if (req.readyState == 4 && req.status == 200)
        {
            var res = parse_upload_response (req.responseText);
            if (res === null)
                return;

            var expiryDate = '';
            if (async_global_time != 'none')
            {
              // convert time (local time + selected expiry date)
              var localDatetime = new Date();
              if(!add_time_string_to_date(localDatetime, async_global_time)) {
                pop_failure ('Error: Date can not be parsed');
                return;
              }
              expiryDate = localDatetime;
            }

            show_link (res[0], res[1], res[2], expiryDate);
        }
    }
    req.open ("POST", 'script.php?end_async' , true);

    var form = new FormData();
    form.append ("ref", async_global_ref);
    form.append ("code", code);
    req.send (form);
}

function start_upload (max_chunk_size)
{
    document.getElementById('upload').style.display = 'none';
    document.getElementById('uploading').style.display = '';
    upload (max_chunk_size);
}

function upload (max_chunk_size)
{
    var one_time_checkbox = document.getElementById('one_time_download');
    var one_time = one_time_checkbox !== null ? one_time_checkbox.checked : false;
    var mode = upload_current_mode();
    var url_input = document.getElementById('url_select');
    var has_file = upload_has_selected_file();
    var remote_url = url_input ? url_input.value.trim() : '';
    var has_remote_url = upload_has_remote_url();

    if (mode === 'url')
    {
        last_upload_was_folder = false;
        if (!has_remote_url)
        {
            pop_failure ('Paste a remote URL.');
            return;
        }
        remote_url_import (
            remote_url,
            document.getElementById('select_time').value,
            document.getElementById('input_key').value,
            one_time
            );
        return;
    }

    if (!has_file)
    {
        pop_failure ('Choose a local file.');
        return;
    }

    if (selected_files_require_zip())
    {
        last_upload_was_folder = selected_upload_source === 'folder';
        zip_upload (
            max_chunk_size,
            selected_upload_files,
            selected_upload_directories,
            document.getElementById('select_time').value,
            document.getElementById('input_key').value,
            one_time
            );
        return;
    }

    if (check_html5_file_api ())
    {
        last_upload_was_folder = false;
        async_upload_start (
            max_chunk_size,
            selected_upload_files[0],
            document.getElementById('select_time').value,
            document.getElementById('input_key').value,
            one_time
            );
    }
    else
    {
        last_upload_was_folder = false;
        classic_upload (
            selected_upload_files[0],
            document.getElementById('select_time').value,
            document.getElementById('input_key').value,
            one_time
            );
    }
}

var upload_time_estimation_total_size = 42;
var upload_time_estimation_transfered_size = 42;
var upload_time_estimation_transfered_date = 42;
var upload_time_estimation_moving_average_speed = 42;

function upload_time_estimation_init(total_size)
{
    upload_time_estimation_total_size = total_size;
    upload_time_estimation_transfered_size = 0;
    upload_time_estimation_moving_average_speed = 0;
    var d = new Date();
    upload_time_estimation_transfered_date = d.getTime();
}

function upload_time_estimation_add(total_transfered_size)
{
    // Let's compute the current speed
    var d = new Date();
    var speed = upload_time_estimation_moving_average_speed;
    if (d.getTime() - upload_time_estimation_transfered_date != 0) {
        speed = (total_transfered_size - upload_time_estimation_transfered_size)
                / (d.getTime() - upload_time_estimation_transfered_date);
        speed = Math.max(0, speed);
    }
    // Let's compute moving average speed on 30 values
    var m = (upload_time_estimation_moving_average_speed * 29 + speed) / 30;
    // Update global values
    upload_time_estimation_transfered_size = total_transfered_size;
    upload_time_estimation_transfered_date = d.getTime();
    upload_time_estimation_moving_average_speed = m;
}

function upload_time_estimation_speed_string()
{
    // speed ms -> s
    var s = upload_time_estimation_moving_average_speed * 1000;
    var res = 0;
    var scale = '';
    if (s <= 1000)
    {
        res = s.toString();
        scale = "B/s";
    }
    else if (s < 1000000)
    {
        res = Math.floor(s/100) / 10;
        scale = "KB/s";
    }
    else
    {
        res = Math.floor(s/100000) / 10;
        scale = "MB/s";
    }
    if (res == 0)
        return '';
    return res.toString() + ' ' + scale;
}

function milliseconds_to_time_string (milliseconds)
{
    function numberEnding (number) {
        return (number > 1) ? translate ('PLURAL_ENDING') : '';
    }

    var temp = Math.floor(milliseconds / 1000);
    var years = Math.floor(temp / 31536000);
    if (years) {
        return years + ' ' + translate ('YEAR') + numberEnding(years);
    }
    var days = Math.floor((temp %= 31536000) / 86400);
    if (days) {
        return days + ' ' + translate ('DAY') + numberEnding(days);
    }
    var hours = Math.floor((temp %= 86400) / 3600);
    if (hours) {
        return hours + ' ' + translate ('HOUR') + numberEnding(hours);
    }
    var minutes = Math.floor((temp %= 3600) / 60);
    if (minutes) {
        return minutes + ' ' + translate ('MINUTE') + numberEnding(minutes);
    }
    var seconds = temp % 60;
    if (seconds) {
        return seconds + ' ' + translate ('SECOND') + numberEnding(seconds);
    }
    return translate ('LESS_1_SEC');
}

function upload_time_estimation_time()
{
    // Estimate remaining time
    if (upload_time_estimation_moving_average_speed <= 0)
        return 0;
    return (upload_time_estimation_total_size - upload_time_estimation_transfered_size)
            / upload_time_estimation_moving_average_speed;
}

var chrono_last_update = 0;
var chrono_time_ms = 0;
var chrono_time_ms_last_update = 0;
function chrono_update(time_ms)
{
    var d = new Date();
    var chrono = 0;
    // Don't update too often
    if (d.getTime() - chrono_last_update < 3000 &&
        chrono_time_ms_last_update > 0)
        chrono = chrono_time_ms;
    else
    {
        chrono_last_update = d.getTime();
        chrono_time_ms = time_ms;
        chrono = time_ms;
        chrono_time_ms_last_update = d.getTime();
    }

    // Adjust chrono for smooth estimation
    chrono = chrono - (d.getTime() - chrono_time_ms_last_update);

    // Let's update chronometer
    var time_str = '';
    if (chrono > 0)
        time_str = milliseconds_to_time_string (chrono);
    return time_str;
}

var upload_speed_refresh_limiter_last_update = 0;
var upload_speed_refresh_limiter_last_value = '';
function upload_speed_refresh_limiter(speed_str)
{
    var d = new Date();
    if (d.getTime() - upload_speed_refresh_limiter_last_update > 1500)
    {
        upload_speed_refresh_limiter_last_value = speed_str;
        upload_speed_refresh_limiter_last_update = d.getTime();
    }
    return upload_speed_refresh_limiter_last_value;
}

// document.ready()
document.addEventListener('DOMContentLoaded', function(event) {
    // Search for all datetime fields and convert the time to local timezone
    convertAllDatetimeFields();
});

// Add copy event listeners
function copyLinkToClipboard(link_id) {
    var focus = document.activeElement;
    var e = document.getElementById(link_id);

    var tmp = document.createElement("textarea");
    document.body.appendChild(tmp);
    tmp.textContent = e.href;
    tmp.focus();
    tmp.setSelectionRange(0, tmp.value.length);
    document.execCommand("copy");
    document.body.removeChild(tmp);

    focus.focus();
}

function addCopyListener(button_id, link_id) {
    if(document.getElementById(button_id)){
        document.getElementById(button_id)
            .addEventListener("click", function() {
                copyLinkToClipboard(link_id);});
    }
}

function copyTextToClipboard(text_id){
    var copyText = document.getElementById(text_id);
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    navigator.clipboard.writeText(copyText.value);
}

function addTextCopyListener(button_id, text_id) {
    if(document.getElementById(button_id)){
        document.getElementById(button_id)
            .addEventListener("click", function() {
                copyTextToClipboard(text_id);});
    }
}

function set_dark_mode() {
    let steel_sheet = <?php echo json_encode('media/' . $cfg['dark_style'] . '/style.css.php'); ?>;
    let shortcut_icon = <?php echo json_encode('media/' . $cfg['dark_style'] . '/favicon.ico'); ?>;
    document.getElementById('stylesheet').href = steel_sheet;
    document.getElementById('shortcut_icon').href = shortcut_icon;
}

function set_light_mode() {
    let steel_sheet = <?php echo json_encode('media/' . $cfg['style'] . '/style.css.php'); ?>;
    let shortcut_icon = <?php echo json_encode('media/' . $cfg['style'] . '/favicon.ico'); ?>;
    document.getElementById('stylesheet').href = steel_sheet;
    document.getElementById('shortcut_icon').href = shortcut_icon;
}

function color_scheme_preferences() {

    let dark_mode_steel_sheet = <?php echo json_encode('media/' . $cfg['dark_style'] . '/style.css.php'); ?>;
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        set_dark_mode();
    } else {
        set_light_mode();
    }

    // When user change its preference
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', lightMode => {
        lightMode.matches ? set_dark_mode() : set_light_mode();
    });
}

// @license-end
