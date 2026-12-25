<?php
/* =====================================================================
   Logos des outils affiches dans la section « Mes outils ».
   [libelle, fichier dans assets/img/tools] ; groupes nommes dans
   data/i18n.php (tool_groups). Sources : devicon (MIT) et Simple Icons
   (CC0), telecharges et heberges en local : aucune requete externe.
   ===================================================================== */

if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [
  'sec' => [
    ['Fortinet', 'si-fortinet.svg'], ['Kali Linux', 'si-kalilinux.svg'], ['Wireshark', 'si-wireshark.svg'],
    ['OPNsense', 'si-opnsense.svg'], ['pfSense', 'si-pfsense.svg'], ['Cloudflare', 'si-cloudflare.svg'],
  ],
  'net' => [
    ['Cisco', 'si-cisco.svg'], ['Linux', 'si-linux.svg'], ['Debian', 'debian.svg'], ['Windows', 'windows.svg'],
    ['Proxmox', 'si-proxmox.svg'], ['XCP-ng', '../brands/xcpng.png'], ['VirtualBox', 'si-virtualbox.svg'],
    ['OpenStack', 'openstack.svg'], ['Raspberry Pi', 'raspberrypi.svg'], ['Ubiquiti', 'si-ubiquiti.svg'],
    ['ESP32', 'si-espressif.svg'],
  ],
  'dev' => [
    ['Python', 'python.svg'], ['PHP', 'php.svg'], ['JavaScript', 'javascript.svg'], ['HTML', 'html.svg'],
    ['CSS', 'css.svg'], ['MySQL', 'mysql.svg'], ['SQLite', 'sqlite.svg'], ['FastAPI', 'fastapi.svg'],
    ['Bash', 'bash.svg'], ['PowerShell', 'powershell.svg'], ['Java', 'java.svg'], ['C++', 'cplusplus.svg'],
    ['Arduino', 'arduino.svg'], ['Git', 'git.svg'], ['VS Code', 'vscode.svg'],
  ],
];
