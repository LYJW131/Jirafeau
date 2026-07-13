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

/*
 * This stylesheet is the default stylesheet for Jirafeau.
 * The content is dynamically generated for easier handling.
 */

header('Content-type: text/css');

?>

/* ==========================================================================
   Summary

   1 = Basic Style
   2 = Copyright
   3 = Options
   4 = Upload
   5 = Terms of service
   6 = Install
   7 = Admin
   8 = Download page

   ========================================================================== */

/* ==========================================================================
   1 = Basic Style
   ========================================================================== */

body {
  background: #efebe9;
  font-family: Arial, sans-serif;
  line-height: 1.5;
  margin: 0;
  min-width: 0;
}

#content {
  box-sizing: border-box;
  margin: 0 auto;
  max-width: 64em;
  padding: 1.25em 2em 2em;
}

h1 a {
  display: block;
  background: url(logo-jirafeau.svg) no-repeat;
  background-size: 100% 100%;
  text-indent: -9999px;
  width: 156px;
  height: 149px;
  margin: 0 auto 1.5em;
  position: relative;
  left: 0.4em;
}

h2 {
  text-align: center;
  color: #795548;
}

fieldset {
  border: 0;
  padding: 1.5em;
  margin: 0 auto;
  border-radius: 8px;
  width: 20em;
  border: 7px dashed #bcaaa4;
  min-height: 15em;
  min-width: 30em;
  position: relative;
}

legend {
  padding: 0.5em 1em;
  background: #efebe9;
  color: #663D1C;
  font-size: 1.2em;
  display: block;
  min-width: 8em;
  text-align: center;
}

table a {
  color: #000;
}

table a:hover,
table a:focus {
  text-decoration: none;
}

input[type="submit"],
input[type="button"] {
  background: #0D9CB2;
  border: 0;
  padding: 0.4em 2.2em;
  font-size: 1.1em;
  color: #FFF;
  border-bottom: 5px solid #085B69;
  cursor: pointer;
  margin: 10px;
}

select,
input[type="text"],
input[type="url"],
input[type="password"] {
  border: 1;
  padding: 5px 5px;
  font-size: 1em;
}

select { width: 100%; }

input[type="submit"]:hover,
input[type="submit"]:focus,
input[type="button"]:hover,
input[type="button"]:focus {
  border: 0;
  position: relative;
  background: #085B69;
  border-bottom: 5px solid #0D9CB2;
  margin-bottom: 10px;
}

.inner {
  margin-top: 3em;
}

#upload fieldset {
  background: transparent;
  box-sizing: border-box;
  max-width: 42em;
  min-height: 0;
  min-width: 0;
  padding: 1.25em;
  width: 100%;
  transition: border-color 0.2s ease;
}

#upload {
  margin: 0 auto;
  max-width: 42em;
}

#upload legend {
  height: 1px;
  margin: -1px;
  min-width: 0;
  overflow: hidden;
  padding: 0;
  position: absolute;
  width: 1px;
  clip: rect(0 0 0 0);
}

#upload fieldset:hover {
  border-color: #663D1C;
}

.upload-tabs {
  display: flex;
  justify-content: center;
  gap: 0;
  border-bottom: 3px solid #d7d1cf;
  margin: 0 auto 1.25em;
  position: relative;
  z-index: 20;
}

.upload-tabs button {
  background: transparent;
  border: 0;
  border-bottom: 5px solid transparent;
  color: #bcaaa4;
  cursor: pointer;
  font-size: 1.2em;
  font-weight: bold;
  flex: 1 1 50%;
  min-height: 3.25em;
  padding: 0.6em 0.75em 0.5em;
}

.upload-tabs button.active {
  border-bottom-color: #0D9CB2;
  color: #663D1C;
}

.upload-tabs button:hover,
.upload-tabs button:focus {
  color: #663D1C;
}

.upload-panel {
  display: none;
}

.upload-panel.active {
  display: block;
}

#upload > form {
  text-align: center;
}

#upload p {
  margin: 0;
}

.hidden-file-input {
  display: none;
}

.upload-picker-icons {
  display: grid;
  gap: 1em;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  min-height: 12em;
  position: relative;
  z-index: 20;
}

.upload-picker-icon {
  align-items: center;
  background: rgba(239, 235, 233, 0.82);
  border: 2px solid #bcaaa4;
  border-radius: 6px;
  color: #bcaaa4;
  cursor: pointer;
  display: flex;
  flex-direction: column;
  gap: 0.65em;
  min-height: 11em;
  justify-content: center;
  padding: 0;
  width: 100%;
}

.upload-picker-icon svg {
  fill: none;
  height: 4.75em;
  stroke: currentColor;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-width: 6;
  width: 5.5em;
}

.upload-picker-icon span {
  color: #663D1C;
  font-size: 1em;
  font-weight: bold;
}

.upload-picker-icon:hover,
.upload-picker-icon:focus {
  border-color: #0D9CB2;
  color: #663D1C;
}

#upload.file-selected fieldset {
  background-image: none;
}

#upload.upload-mode-url fieldset {
  background-image: none;
}

#upload.upload-drag-over fieldset {
  border-color: #0D9CB2;
}

#url_select {
  box-sizing: border-box;
  margin-top: 2.5em;
  max-width: 28em;
  width: 90%;
}

#upload_panel_url {
  min-height: 12em;
}

#upload.upload-ready #url_select {
  margin-top: 1em;
}

.file-selection-summary {
  color: #663D1C;
  font-weight: bold;
  margin-top: 0.8em;
  position: relative;
  z-index: 20;
}

.folder-select-row {
  margin-top: 0.6em;
  position: relative;
  z-index: 20;
}

.file-selection-list {
  list-style: none;
  margin: 0.5em auto;
  max-width: 28em;
  max-height: 12em;
  overflow-y: auto;
  padding: 0;
  position: relative;
  text-align: left;
  z-index: 20;
}

.file-selection-list li {
  border-bottom: 1px solid #d7d1cf;
  display: flex;
  gap: 0.75em;
  justify-content: space-between;
  padding: 0.25em 0;
}

.file-selection-remove {
  background: transparent;
  border: 0;
  color: #663D1C;
  cursor: pointer;
  font-size: 1.1em;
  line-height: 1;
  padding: 0 0.35em;
}

.file-selection-remove:hover,
.file-selection-remove:focus {
  color: #0D9CB2;
}

#clear_file_selection {
  background: transparent;
  border: 1px solid #bcaaa4;
  color: #663D1C;
  display: none;
  font-size: 0.9em;
  margin: 0.5em;
  padding: 0.2em 0.8em;
}

#clear_file_selection:hover,
#clear_file_selection:focus {
  background: #efebe9;
  border: 1px solid #663D1C;
  color: #663D1C;
  margin-bottom: 0.5em;
}


/* ==========================================================================
   2 = Copyright
   ========================================================================== */

#copyright {
  text-align: center;
  font-size: 0.8em;
  color: #795548;
  margin: 2em auto 0;
  max-width: 48em;
}

#copyright p {
  margin: 0;
}

#copyright a {
  color: #795548;
  text-decoration: none;
}

#copyright a:hover,
#copyright a:focus {
  text-decoration: underline;
}

/* ==========================================================================
   3 = Options
   ========================================================================== */

#options {
  position: relative;
  z-index: 10;
  width: 100%;
  height: 90%;
}

#option_table {
  border-collapse: collapse;
  margin: 0 auto;
  max-width: 28em;
  width: 100%;
}

#option_table td {
  padding: 0.2em 0.35em;
}

#options tr { height: 2.7em; }

#option_table tr:first-child {
  width: 100%;
  height: 100%;
}

#option_table td:first-child {
}

#options input[type="submit"] {
  position: relative;
  margin: 1em auto;
}

/* ==========================================================================
   4 = Upload
   ========================================================================== */

#upload_finished,
#uploading,
.message,
.info,
.error {
  text-align: center;
  color: #795548;
  padding-left: 3em;
}

#upload_finished > p:nth-child(1) {
  color: #0D9CB2;
  font-weight: bold;
}

#upload_finished div p:nth-child(1) {
  font-weight: bold;
}

#upload_finished a {
  text-decoration: none;
  color: #795548;
}

#uploading a {
  font-weight: bold;
  text-decoration: none;
  color: #795548;
}

#uploaded_percentage {
  font-size: 2em;
  font-weight: bold;
}

#upload_finished a:hover,
#uploading a:hover,
#upload_finished a:focus,
#uploading a:focus {
  text-decoration: underline;
}

.message,
.error {
  color: #d55548;
  font-style: italic;
  font-weight: bold;
}

#upload_link_email {
  margin-left: 10px;
}

#upload_image_email {
  padding-left: 20px;
  padding-bottom: 15px;
  background: url(email.png) no-repeat;
}

#show_password {
  flex: 1 1 auto;
  position: absolute;
  right: 0%;
  background: none;
  border: none;
  cursor: pointer;
  opacity: 30%;
}
#show_password:hover {
  opacity: 100%;
}

.passwordcolumn {
  display: flex;
  position: relative;
  align-items: center;
  width: 100%;
}

/* ==========================================================================
   5 = Terms of service
   ========================================================================== */

textarea[readonly="readonly"] {
  border: 0;
  color: #795548;
  font-family: Arial, sans-serif;
  background: none;
  margin: auto;
  display: block;
}

textarea[readonly="readonly"] + p,
textarea[readonly="readonly"] + p + p {
  text-align: center;
  color: #795548;
}

textarea[readonly="readonly"] + p a,
textarea[readonly="readonly"] + p + p a {
  font-weight: bold;
  text-decoration: none;
  color: #795548;
}

textarea[readonly="readonly"] + p a:hover,
textarea[readonly="readonly"] + p + p a:hover,
textarea[readonly="readonly"] + p a:focus,
textarea[readonly="readonly"] + p + p a:focus {
  text-decoration: underline;
}

/* ==========================================================================
   6 = Install
   ========================================================================== */

#install fieldset,
#install + fieldset {
  width: auto;
  max-width: 50em;
  border: 7px dashed #bcaaa4;
}

#install table,
#install + fieldset table {
  width: 100%;
  border-collapse: collapse;
}

#install td,
#install + fieldset td {
  padding: 0.5em 1em;
  border-bottom: 0;
}

#install td:empty {
  width: 13.1em;
}

#install table form:nth-child(odd),
#install + fieldset tr:nth-child(odd) {
  background: #bcaaa4;
}

#install fieldset > form {
  margin-top: 2em;
  text-align: center;
}

#install form {
  display: table;
  width: 100%;
}

#install td:last-child { text-align: left; }

#install .info { width: 19em; }

#install input[type="submit"] {
  min-width: 10.5em;
}

#install + fieldset table {
  font-size: 0.9em;
}

#install + fieldset td:first-child input[type="submit"] {
  background: none;
  padding: 0;
  color: #000;
  font-weight: bold;
  border-bottom: 0;
}

#install + fieldset td:first-child input[type="submit"]:hover,
#install + fieldset td:first-child input[type="submit"]:focus {
  text-decoration: underline;
}

/* ==========================================================================
   7 = Admin
   ========================================================================== */

#admin fieldset,
#admin + fieldset {
  width: auto;
  max-width: 60em;
  border: 7px dashed #bcaaa4;
}

#admin table,
#admin + fieldset table {
  width: 100%;
  border-collapse: collapse;
  border-bottom: 2px solid #FFF;
}

#admin td,
#admin + fieldset td {
  padding: 0.5em 1em;
  border: 2px solid #FFF;
  border-bottom: 0;
}

#admin td:empty {
  width: 13.1em;
}

#admin table form:nth-child(odd),
#admin + fieldset tr:nth-child(odd) {
  background: #bcaaa4;
}

#admin fieldset > form {
  margin-top: 2em;
  text-align: center;
}

#admin form {
  display: table;
  width: 100%;
}

#admin td:last-child { text-align: left; }

#admin .info { width: 19em; }

#admin input[type="submit"] {
  min-width: 10.5em;
}

#admin + fieldset table {
  font-size: 0.9em;
}

#admin + fieldset td:first-child input[type="submit"] {
  background: none;
  padding: 0;
  color: #000;
  font-weight: bold;
  border-bottom: 0;
}

#admin + fieldset td:first-child input[type="submit"]:hover,
#admin + fieldset td:first-child input[type="submit"]:focus {
  text-decoration: underline;
}

/* ==========================================================================
   8 = Download page
   ========================================================================== */

#self_destruct {
  font-weight: bold;
  color: red;
  background-image: url('pixel_bomb.png');
  background-size: 40px 40px;
  background-repeat: no-repeat;
  padding-left: 40px;
  padding-top: 10px;
  padding-bottom: 10px;
}

@media (max-width: 600px) {
  #content {
    padding: 0.75em;
  }

  h1 a {
    height: 130px;
    margin-bottom: 1em;
    width: 136px;
  }

  #upload fieldset {
    border-width: 3px;
    padding: 0.85em;
  }

  .upload-tabs button {
    font-size: 1em;
    padding-left: 0.35em;
    padding-right: 0.35em;
  }

  .upload-picker-icons {
    gap: 0.65em;
    min-height: 0;
  }

  .upload-picker-icon {
    min-height: 8.5em;
  }

  .upload-picker-icon svg {
    height: 3.75em;
    width: 4.25em;
  }

  .upload-picker-icon span {
    font-size: 0.9em;
  }

  #url_select {
    margin-top: 1.5em;
    width: 100%;
  }

  #upload_panel_url {
    min-height: 9em;
  }

  #upload_finished,
  #uploading,
  .message,
  .info,
  .error {
    padding-left: 0;
  }

  #option_table td:first-child {
    white-space: nowrap;
  }

  #copyright {
    line-height: 1.8;
    margin-top: 1.5em;
  }
}
