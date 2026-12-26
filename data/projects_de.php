<?php
/* Projets en allemand. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, Erkennungssonde für Netz und WLAN',
  'summary' => 'Eine Sonde, die unbekannte Geräte findet, indem sie das Kabelnetz und das 2,4-GHz-WLAN abgleicht, ohne etwas auf den Rechnern zu installieren.',
  'role' => 'Projektleiter, Team aus vier Personen',
  'story' => [
    'Um ein Netzwerk zu schützen, muss man wissen, was gerade daran hängt. Übliche Inventar-Tools sehen nur die gemeldeten Rechner, weil sie auf ein kleines Programm angewiesen sind, das auf jedem installiert ist. Ein fremdes Gerät hat keines.',
    'AURA baut auf NetAlertX auf, das die Rechner im kabelgebundenen Netz erkennt, und ergänzt, was fehlt: WLAN-Mitschnitt mit einer Kismet-Sonde auf einem Raspberry Pi, Abgleich beider Quellen, eine Karte des Standorts und Alarme.',
    'Vier Demo-Szenarien leiten das Projekt: ein unbekanntes Gerät, das sich anschließt, ein fremder WLAN-Zugangspunkt, der bis zur Switch-Buchse zurückverfolgt wird, an der er hängt, ein Handy-Hotspot, der die Firewall umgeht, und ein nicht gemeldeter Switch, den mehrere Geräte hinter derselben Buchse verraten.',
    'Ich leite das Team und baue das Überwachungs-Dashboard: eine FastAPI-API, eine SQLite-Datenbank, Topologie, Zeitleiste, Konten und ein Anmeldeprotokoll. Seit Version 3.1 lösen fünf fehlgeschlagene Anmeldungen in Folge einen Vorfall für die Administratoren aus.',
    'Vier Personen ein Jahr lang zu leiten, lehrt mich so viel wie der Code: Arbeit in Pakete aufteilen, ein Änderungsprotokoll führen, vor dem Zusammenführen testen (bisher über 200 automatische Tests) und die Arbeit vor einer Jury präsentieren.',
  ],
  'links' => [0 => 'Projektwebsite'],
],

'kifaitoo-windows' => [
  'title' => 'Windows-Netzwerk an zwei Standorten',
  'summary' => 'Eine Active-Directory-Domäne in zwei Gebäuden, mit doppelt vorhandenen Netzdiensten (DNS, DHCP) für den Fall eines Ausfalls.',
  'period' => '5. Semester',
  'role' => 'SAÉ-Projekt',
  'story' => [
    'Die fiktive Firma Kifaitoo sitzt in zwei Gebäuden, Barnave und Alpes. Jede Abteilung bekam ihr eigenes Teilnetz in passender Größe (VLSM), und zwei Windows-Router mit statischen Routen verbinden die beiden Standorte.',
    'Zwei Domänencontroller mit Windows Server 2025 übernehmen Verzeichnisdienst und DNS. DHCP ist zu je 50 % auf die beiden Server verteilt: Fällt einer aus, übernimmt der andere den gesamten Dienst. Active-Directory-Standorte leiten jeden Rechner zum Controller im eigenen Gebäude.',
    'Die Rechte auf Ordner laufen über Gruppen (AGDLP-Methode), und jeder sieht nur die Ordner, auf die er Zugriff hat. Zwei von der Domäne verteilte Regeln (GPO) schränken Systemsteuerung und Papierkorb ein.',
    'Mehr Sicherheit war nicht Teil der Aufgabe: Die Windows-Firewall ist auf Servern und Routern ausgeschaltet. Im echten Betrieb dürften nur die nötigen Ports offen sein (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'Die beiden Gebäude, ihre Abteilungen und die replizierenden Server.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Virtualisierte Web-Infrastruktur',
  'summary' => 'Vier virtuelle Debian-Maschinen auf XCP-ng: ein Gateway, ein WordPress, ein Nextcloud und ein Backup-Server.',
  'period' => 'Semester 5',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe vier virtuelle Debian-Maschinen in der XCP-ng-Cloud des IUT installiert. Die erste ist das Gateway: Sie filtert den Verkehr und schickt jeden Besucher zur richtigen Seite. Auf den drei anderen liegen ein WordPress, ein Nextcloud und die Backups.',
    'Das Gateway verbindet die Außenwelt mit dem internen Netz, mit nftables. Den direkten Internetzugang der anderen Maschinen habe ich bewusst gekappt. Um sie zu verwalten, gehe ich zuerst über das Gateway, per SSH mit einem Schlüssel.',
    'Bei jedem Neustart fiel das Netz aus: Zwei Werkzeuge, ifupdown und NetworkManager, stritten sich um die Konfiguration. Seitdem behalte ich pro Maschine nur noch eines.',
  ],
  'gallery' => [
    'Die genutzten Ressourcen, gesehen in Xen Orchestra.',
    'Nur eine Maschine ist erreichbar, die anderen bleiben im internen Netz.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: zwei Windows-Standorte auf Proxmox',
  'summary' => 'Zehn virtuelle Maschinen auf einem einzigen Proxmox: Zentrale und Filiale, verbunden durch einen verschlüsselten Tunnel, ein Active Directory, geteilte Ordner und ein Rechner nur für die Verwaltung.',
  'period' => '5. Semester',
  'role' => 'Arbeit im Zweierteam',
  'story' => [
    'Die Aufgabe war, das Informationssystem einer fiktiven Firma, ACME.inc, mit Zentrale und Niederlassung aufzubauen. Alles läuft auf einem einzigen Proxmox-9.2-Host, insgesamt zehn VMs. Ich habe es im Zweierteam umgesetzt.',
    'Jeder Standort hat seine eigene pfSense-Firewall und getrennte Netze (VLANs). Ein verschlüsselter IPsec-Tunnel verbindet beide, und jede Schnittstelle hat eigene Filterregeln. Die beiden Domänencontroller laufen mit Windows Server Core, also ohne Desktop: Wir verwalten sie per PowerShell von einem Bastion-Host aus, einem Rechner nur für diesen Zweck.',
    'Die geteilten Ordner werden zwischen beiden Standorten kopiert (DFS), und die Rechte laufen über Gruppen (AGDLP-Methode). Wir haben sie mit vier Testkonten geprüft, von einem Rechner der Zentrale und einem der Filiale aus: Jedes Konto hat genau die vorgesehenen Zugriffe. Dazu kommen Gruppenrichtlinien, ein eigenes Administratorpasswort für jede Maschine (LAPS), die Pflicht zur Signatur beim Dateiaustausch (SMB), die Sammlung der Sicherheitsprotokolle, ein Veeam-Backup des Dateiservers und eine Sicherheitsübersicht nach den Leitfäden der ANSSI.',
    'Einiges hat gehakt. Windows hatte sich auf der falschen Festplatte installiert, die wir vergrößern und mit diskpart neu aufteilen mussten. Das automatische Tippen in der Konsole verschluckte Großbuchstaben auf einer AZERTY-Tastatur, also haben wir die Befehle von Hand eingegeben. Der Bastion-Host startete erst, als wir die Prozessoreinstellung der VM korrigiert hatten.',
    'Stand am 11. Dezember, dem Tag der Vorführung: Die beiden Controller gleichen sich ab, und die geteilten Ordner sind von beiden Seiten des Tunnels erreichbar. Drei Punkte sind noch offen: die zweite DFS-Wurzel (ein Datenfluss ist zwischen den Standorten blockiert), die Verwaltungswerkzeuge auf dem Bastion-Host, die Internetzugang brauchen, und die Snapshots der VMs. Ich habe einen Testplan geschrieben, Maschine für Maschine, mit dem erwarteten Ergebnis jedes Befehls. Er war unser Leitfaden bei der Vorführung.',
  ],
  'gallery' => [
    'Zugriffstest auf den geteilten Ordner, mit einem erfundenen Konto.',
    'Zentrale und Filiale, verbunden über einen IPsec-Tunnel.',
  ],
],

'durcissement-linux' => [
  'title' => 'Härtung von Debian-Servern',
  'summary' => 'Vier Übungen zur Absicherung von Debian-Servern: geschützter Start, verschlüsselte Festplatte, SSH, Firewall, Zertifikate und eingeschränkte Rechte für Apache.',
  'period' => '5. Semester',
  'role' => 'Praktikumsreihe',
  'story' => [
    'Vier Termine nach demselben Prinzip: von Debian-Servern in Standardinstallation ausgehen und die Türen eine nach der anderen schließen. Alles läuft in VirtualBox, mit einem Reverse-Proxy, einem Webserver, einem Backup-Server und einem Bastion-Host.',
    'Zuerst der Start und die Festplatte: ein Passwort für GRUB, LVM-Volumes, dann /var auf ein mit LUKS verschlüsseltes Volume verschoben. Danach die Konten: strengere Passwörter, begrenzte Administratorrechte (sudo), Dateiübertragungen, die auf einen Ordner beschränkt sind (SFTP), Ressourcenlimits und ein Einmalcode (TOTP) für die Anmeldung per SSH.',
    'Auf der Netzseite ignoriert die nftables-Firewall alles, was von außen kommt, ohne zu antworten. Die SSH-Ports bleiben geschlossen und öffnen sich erst nach einer Reihe von Verbindungen in der richtigen Reihenfolge: Das ist Port Knocking. Diese Reihe habe ich danach in einem Mitschnitt des Verkehrs wiedergefunden, denn sie wird unverschlüsselt übertragen. Port Knocking versteckt den Dienst, prüft aber nicht, wer sich verbindet, also bleibt der SSH-Schlüssel dahinter Pflicht.',
    'Die letzte Sitzung sammelt die Protokolle mit rsyslog auf einem Server, baut mit OpenSSL eine zweistufige Zertifizierungsstelle, die ein Zertifikat auch sperren kann, und begrenzt mit AppArmor, was Apache darf. Das in der Aufgabe vorgesehene Apache-Profil gab es auf meinem Debian nicht. Ich habe es von Hand geschrieben.',
    'Die hostbasierte SSH-Authentifizierung hat mich an drei Details aufgehalten: Dateirechte, eine fehlende Datei auf einem der Ziele und die IP-Adresse, die zusätzlich zum Namen eingetragen werden muss, wenn die DNS-Auflösung abgeschaltet ist. Jede Falle steht in einer Notiz, mit dem Befehl, der sie behebt.',
  ],
  'gallery' => [
    'Proxy und Bastion filtern alles, was von außen kommt.',
    'Das knockd-Protokoll: Die richtige Portfolge öffnet SSH, eine andere schließt es.',
    'Mit Schlüssel klappt die Verbindung. Ohne wird sie abgelehnt.',
    'AppArmor aktiv: Aus Apache heraus kann ein Skript weder schreiben noch Befehle ausführen.',
    'Der Webserver antwortet über TLS 1.3, mit einem Zertifikat der eigenen Labor-CA.',
  ],
],

'supervision-nagios' => [
  'title' => 'Überwachung mit Nagios und Centreon',
  'summary' => 'Linux- und Windows-Rechner, überwacht mit Nagios, danach ein Cisco-Switch, überwacht mit Centreon, mit einer Warnung bei falschem Passwort.',
  'period' => '5. Semester',
  'role' => 'Praktikumsreihe',
  'story' => [
    'Erstes Praktikum: Ein Nagios Core auf Debian 13 soll einen Linux-Client, einen Windows-Client, das Gateway sowie DNS und DHCP des Raums überwachen. Die gelieferte Host-Vorlage war unvollständig. Die Hosts blieben grau, bis ich den Prüfbefehl ergänzt hatte.',
    'DNS und DHCP werden über ihren Dienst geprüft, nicht per Ping. Den Befehl check_dns gab es nicht, also habe ich ihn definiert. Der Windows-Client blockierte Ping: Sein Zustand läuft über den NCPA-Agenten, der auch CPU, Speicher und Platte meldet. Am Ende überwacht Nagios 8 Hosts und 15 Dienste, mit einer Netzwerkkarte.',
    'Zweite Übung: Centreon und ein Cisco-2960-Switch, abgefragt über SNMP v2c, mit einer Prüfung pro Port. Dazu kam der umgekehrte Weg: Fragt jemand den Switch mit einem falschen SNMP-Passwort (der „Community“) ab, meldet sich der Switch von selbst, der Dienst wird kritisch und das Protokoll nennt die Adresse des Absenders.',
    'Zwei Störungen haben Zeit gekostet. Die Centreon-VM bekam hinter dem Switch keine Adresse mehr: Ich habe ihr eine feste IP gegeben. Die Prüfungen liefen nach einer Uhrabweichung von einer Stunde nicht mehr: Die Dienste mussten neu gestartet werden.',
    'In Wireshark ist dieses SNMP-v2c-Passwort im Klartext zu lesen. Im echten Betrieb braucht es SNMPv3, das die Identität prüft und verschlüsselt, dazu eine Liste der erlaubten Adressen. Das Dashboard und die Mail-Benachrichtigungen waren freiwillig, ich habe sie nicht gemacht.',
  ],
  'gallery' => [
    'Nagios: Zustand der Rechner. Der Windows-Client antwortet nicht.',
    'Die Karte der überwachten Rechner.',
    'Centreon: Ein verdächtiger SNMP-Zugriff löst einen kritischen Alarm aus.',
    'Der NCPA-Agent unter Windows: Festplatte, Speicher und Prozessor.',
  ],
],

'audit-ipbx' => [
  'title' => 'Sicherheitsaudit einer IP-Telefonanlage mit SIPVicious',
  'summary' => 'Suche nach Server, Nebenstellen und Passwörtern auf einer FreePBX-Telefonanlage im Labor, danach Absicherung und neuer Test. Alles in einem abgeschotteten Netz.',
  'period' => '5. Semester',
  'role' => 'Zweierteam',
  'story' => [
    'Das Praktikum macht uns zu Auditoren: Eine fiktive Firma lässt ihr FreePBX 17 prüfen. Alles findet in einer isolierten Praktikumsumgebung ohne Weg ins Internet statt, mit einer angreifenden VM und einer Ziel-VM. Dieses FreePBX hatten wir im Praktikum davor aufgebaut: Nebenstellen, Voicemail, Sprachmenü und SRTP-Verschlüsselung.',
    'Die Suche findet den Server in Sekunden, samt Version, weil er sie in seinen Antworten selbst nennt (User-Agent-Header). Die Suche nach Nebenstellen bringt nichts: Asterisk 22 nutzt nur noch PJSIP, das für eine vorhandene und eine unbekannte Nebenstelle gleich antwortet. Die Aufgabe zielte auf das alte Modul chan_sip, deshalb haben wir aufgeschrieben, warum der Angriff scheitert.',
    'Die Standardpasswörter waren stark, und fail2ban lief bereits. Für die Vorführung haben wir ein Testkonto absichtlich geschwächt. Sein vierstelliges Geheimnis fällt sofort, ein Wörterbuchwort fällt beim ersten Versuch. Mit diesem Konto meldet sich ein Softphone an und ruft eine andere Nebenstelle an. Das zufällige Geheimnis mit 32 Zeichen hat allen drei Techniken standgehalten.',
    'Auf der Verteidigungsseite: überall starke Passwörter, anonyme Anrufe abgeschaltet, fail2ban wieder aktiv. Eine Überraschung dabei: Wer eine fail2ban-Regel stoppt, löscht sie, und wir mussten den ganzen Dienst neu starten, um sie zurückzubekommen. Beim neuen Test wird unsere Adresse schon beim ersten Versuch gesperrt.',
    'Den SIP-Port zu ändern schützt kaum: Ein Scan über mehrere Ports dauert ein paar Sekunden länger. svcrash haben wir nicht gestartet, es zielt auf den Scanner eines Dritten. Ohne Auftrag fällt das unter Artikel 323-1 des französischen Strafgesetzbuchs.',
  ],
  'gallery' => [
    'svmap erkennt den FreePBX-Server, svwar findet darauf keine Nebenstelle.',
    'fail2ban: 1592 Fehlversuche gezählt, eine Adresse gesperrt.',
    'Die drei in FreePBX angelegten Testnebenstellen.',
    'Ein SIP-Telefon im Gespräch während der Tests.',
  ],
],

'openstack-scripte' => [
  'title' => 'OpenStack-Infrastruktur per Skript bereitgestellt',
  'summary' => 'Bash-Skripte, die für einen Kunden zwei Umgebungen mit je drei virtuellen Maschinen anlegen und löschen, die sich beim Start selbst einrichten.',
  'period' => '5. Semester',
  'role' => 'Arbeit im Zweierteam',
  'story' => [
    'Die Aufgabe: die Infrastruktur eines Kunden mit einem Befehl auf dem OpenStack des IUT bereitstellen und genauso sauber wieder löschen können. Es gibt zwei unabhängige Umgebungen, test und prod. Jede hat einen Proxy, einen Webserver und eine Datenbank unter Debian 13.',
    'Jede Umgebung hat ihr eigenes privates Netz und ihren Router. Die Zugriffe sind auf das Nötigste beschränkt: Von außen ist nur der Proxy erreichbar, der Webserver akzeptiert nur den Proxy, und die Datenbank nur den Webserver. Beim ersten Start installiert cloud-init die Programme und legt drei Benutzer an, deren Administratorrechte von Maschine und Umgebung abhängen.',
    'Mein Teil: die Prüfung der Eingaben und der Konfiguration, die Namen der Ressourcen, das Netz, die Zugriffsregeln, die cloud-init-Vorlagen und der Ablauf der beiden Skripte. Außerdem habe ich das Repository und die Merges betreut.',
    'Das Skript startet nicht, wenn die SSH-Schlüssel fehlen oder die Umgebung schon existiert. Das Löschen lässt sich ohne Fehler wiederholen. Wir haben alles mit einer frischen Kopie des Repositorys noch einmal durchgespielt. Einen Teil des Codes haben wir mit Claude geschrieben und geprüft, und das steht auch im README.',
    'Die Dienste sind installiert, nicht konfiguriert: PostgreSQL lauscht nur auf localhost, und nginx zeigt seine Standardseite. Das steht in den Grenzen des README. Im selben Modul habe ich eine Azure-VM auf drei Arten bereitgestellt: über das Portal, über die Kommandozeile und mit einer Bicep-Vorlage.',
  ],
  'gallery' => [
    'Das Skript lehnt falsche Eingaben ab und sagt, warum.',
    'Zwei identische Umgebungen, vom selben Skript aufgebaut.',
  ],
],

'wifi-avance' => [
  'title' => 'WLAN-Durchsatz an zwei Access Points gemessen',
  'summary' => 'Entfernung, Trennwand, Kanalbreite und gleichzeitige Clients, gemessen an einem Cisco Aironet 1142 und danach an einem UniFi AC Pro.',
  'period' => '5. Semester',
  'role' => 'Zweierteam',
  'story' => [
    'Drei Termine, um zu messen, was den Durchsatz eines WLANs verändert. Zuerst ein autonomer Cisco Aironet 1142, per Kommandozeile über den Konsolenport konfiguriert. Danach ein Ubiquiti UniFi AC Pro, gesteuert von einem Controller auf meinem ThinkPad.',
    'Die Methode bleibt gleich: eine Übertragung von 30 Sekunden mit iperf, dazu an jedem Punkt die Signalstärke, das Rauschen ringsum und die Funkeinstellung, auf die sich die Geräte geeinigt haben. In 1 m Abstand bei 5 GHz liefert der Cisco rund 70 Mb/s bei angezeigten 144 Mb/s. Die echte Geschwindigkeit liegt etwa bei der Hälfte der angezeigten.',
    'Eine Gipskartonwand kostet 9 bis 12 dB Signal. Zwei Geräte, die gleichzeitig senden, teilen sich die Geschwindigkeit, sie addiert sich nicht. Doppelte Kanalbreite, 40 statt 20 MHz, verdoppelt die angezeigte Geschwindigkeit, in der Praxis gewannen wir aber nur 28 %.',
    'Beim UniFi muss man keinen Befehl eintippen: Der Controller erkennt den Zugangspunkt und schickt ihm seine Konfiguration. Unser Testgerät zeigte bei 80 MHz Kanalbreite bis zu 866 Mb/s an, gemessen haben wir nie mehr als 35 Mb/s. Die Grenze lag woanders als bei der Funkverbindung. Gefunden haben wir sie nicht.',
    'Im Bericht nennen wir die Schwächen unserer Messungen: ein anderer Server von Termin zu Termin, nur eine Messung pro Punkt und eine Aufnahme der Nachbarnetze, die zu spät kam, während 31 Netze den Raum belegten. Würde ich das Praktikum wiederholen, finge ich mit dieser Aufnahme an, um einen freien Kanal zu wählen.',
  ],
  'gallery' => [
    'Der UniFi-Zugangspunkt, einer der beiden gemessenen.',
    'Durchsatz und Signal je nach Abstand zum Zugangspunkt.',
    'Der Durchsatz des PCs bricht ein, wenn das iPhone gleichzeitig sendet.',
    'Ausgehandelter und gemessener Durchsatz, von 802.11b bis 802.11n.',
  ],
],

'pbx-yeastar' => [
  'title' => 'Yeastar-Telefonanlage an einem SIP-Trunk',
  'summary' => 'Eine Yeastar-Telefonanlage, im Labor aufgebaut und mit einem Anbieter verbunden (SIP-Trunk), mit geprüften Anrufen in beide Richtungen.',
  'period' => 'November 2026',
  'role' => 'Duales Studium bei AMGCOM',
  'story' => [
    'AMGCOM, wo ich mein duales Studium mache, installiert Telefonie und Internetzugänge. Die Firma bietet bereits eine Telefonanlage (PBX) an und will wissen, ob Yeastar ihr Angebot ergänzen kann. Ich soll eine Testanlage aufbauen und bis zu echten Anrufen kommen.',
    'Ich habe Yeastar P-Series Software Edition in einer virtuellen VMware-Maschine installiert. Die Anlage kommt mit einer festen Adresse, die nicht zum Büronetz passte. Ich habe das virtuelle Netz von VMware an diese Adresse angepasst, statt das Firmennetz anzufassen.',
    'Nach der Aktivierung der Testlizenz habe ich die internen Nummern angelegt und ein Software-Telefon (Softphone) verbunden, um zu testen, ohne die Telefone im Betrieb anzufassen. Die Leitung des Anbieters verband sich nicht: Beim ersten Speichern hatte das Serverfeld einen alten Wert behalten. Außerdem muss die öffentliche Adresse des Standorts beim Anbieter gemeldet sein. Sonst verbindet sich die Leitung zwar, aber ausgehende Anrufe kommen nicht durch.',
    'Ein- und ausgehende Anrufe funktionieren. Offen sind noch der Ton bei einem langen Anruf, die automatische Ansage, die Warteschleife und die Mailbox, danach der schriftliche Vergleich mit der bestehenden Lösung. Diese Arbeit ist die Grundlage meiner Abschlussarbeit im dualen Studium.',
  ],
  'gallery' => [
    'Der Einrichtungsassistent, direkt nach der Aktivierung der Lizenz.',
    'Ein eingehender Anruf auf dem Software-Telefon. Die Nummern sind unkenntlich gemacht.',
    'Der Weg eines Anrufs, vom Softphone bis ins Telefonnetz.',
    'Die fünf im Yeastar angelegten Nebenstellen.',
    'MicroSIP, angemeldet auf Nebenstelle 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Ein Informationssystem absichern',
  'summary' => 'Zwei Firewalls, die füreinander einspringen, fünf getrennte Zonen, ein Webfilter, Zertifikate und eine zentrale Überwachung zum Schutz eines Onlineshops.',
  'period' => 'Semester 4',
  'role' => 'Team aus drei Personen',
  'story' => [
    'Zu dritt haben wir acht VMs aufgebaut, um die Web-Infrastruktur eines Reifenhändlers zu härten.',
    'Zwei OPNsense-Firewalls springen füreinander ein: Fällt die erste aus, übernimmt die zweite. Das Netz ist in fünf getrennte Zonen (DMZ) aufgeteilt. Vor den Webservern blockiert ein ModSecurity-Filter mit den OWASP-Regeln die gängigen Angriffe. Zertifikate weisen die Clients aus, und das Active Directory antwortet nur über eine verschlüsselte Verbindung (LDAPS). Die gesamte Verwaltung läuft über einen Bastion-Host mit Zwei-Faktor-Anmeldung.',
    'Die Überwachung habe ich in Wazuh zusammengeführt. Es gleicht die Protokolle der Firewalls, des Webfilters und des Dateiservers (SFTP) ab und meldet jede Änderung an den überwachten Dateien.',
    'Dabei habe ich gelernt, mehrere Verteidigungsschichten zu planen, bevor ich die Werkzeuge auswähle.',
  ],
  'gallery' => [
    'Die Firewall-Regeln für die Anmeldezone.',
    'Fünf Maschinen, von Wazuh überwacht.',
    'Fünf getrennte DMZs hinter zwei redundanten Firewalls.',
    'Die erlaubten Verbindungen und die Logs auf dem Weg zu Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Sicheres Netz über mehrere Standorte',
  'summary' => 'Zentrale und Filialen, verbunden über ein verschlüsseltes VPN, Fernzugriff mit Zwei-Faktor-Anmeldung und gefiltertes Surfen.',
  'period' => 'Semester 3',
  'role' => 'Teamprojekt',
  'story' => [
    'Im Team haben wir eine Zentrale per VPN mit ihren Filialen verbunden, für eine Kette, die 90 davon eröffnen will.',
    'Die Zentrale hat eine OPNsense-Firewall, die Filialen eine pfSense, verbunden durch IPsec-Tunnel mit AES-256-Verschlüsselung. Mitarbeiter unterwegs verbinden sich über OpenVPN mit Zwei-Faktor-Anmeldung. Das Surfen läuft über einen Filter, den Squid-Proxy.',
    'Zwischen OPNsense und pfSense kamen die Tunnel nicht zustande. In den Protokollen sahen wir, dass sich die beiden Firewalls nicht auf dieselbe Weise ausweisen. Gelöst haben wir es, indem beide ihre IP-Adresse als Kennung verwenden müssen.',
    'Seitdem lese ich bei einem defekten VPN zuerst die Protokolle.',
  ],
  'gallery' => [
    'Die Verschlüsselungseinstellung des Tunnels in pfSense.',
    'Die Korrektur in OPNsense: Die IP-Adresse dient als Kennung.',
    'Eine Antivirus-Testdatei, vom Squid-Filter blockiert.',
    'Die Zentrale, die beiden Läden und der Fernzugang.',
  ],
],

'retro-rf' => [
  'title' => 'Reverse Engineering einer Funkfernbedienung',
  'summary' => 'Das Signal einer 433-MHz-Fernbedienung mit einem computergesteuerten Funkgerät aufzeichnen, verstehen und erneut senden.',
  'period' => 'Semester 3',
  'role' => 'Projekt zu zweit',
  'story' => [
    'Zu zweit und mit zwei computergesteuerten Funkgeräten (ADALM-Pluto) habe ich das Signal einer 433-MHz-Fernbedienung aufgezeichnet, um es zu verstehen und dann erneut zu senden.',
    'Mit Universal Radio Hacker haben wir das Signal in Bits übersetzt, um seinen Aufbau zu finden: ein Startsignal, die Adresse der Fernbedienung, dann der Befehl. Danach haben wir es aus GNU Radio erneut gesendet.',
    'Das Senden klappte erst, als wir das Format des Bauteils einhielten, das EV1527-Protokoll: Die LED des Empfängers leuchtete auf. Der Code dieser Fernbedienung ändert sich nie, einmal abgefangen lässt er sich also beliebig oft wiederholen.',
  ],
  'gallery' => [
    'Das Signal der Fernbedienung bei 433,92 MHz.',
    'Das Telegramm der Taste D, in URH demoduliert.',
    'Die Dekodierkette in GNU Radio.',
    'Die Empfängerplatine mit ihren vier Relais.',
  ],
],

'boite-lettres' => [
  'title' => 'Vernetzter Briefkasten',
  'summary' => 'Ein Briefkasten mit Arduino-Sensoren, ein Java-Server und eine App, die Nachrichten in einem selbst entworfenen Format austauschen.',
  'period' => 'Semester 3',
  'role' => 'Teamprojekt',
  'story' => [
    'Ich habe einen Briefkasten entworfen, der Bescheid gibt, sobald Post da ist.',
    'Ein Arduino Mega liest die Sensoren für Öffnung und eingeworfene Post und steuert ein motorisiertes Schloss. Seine Nachrichten gehen per Kabel an einen Java-Server, der sie speichert und den Zustand aktuell hält. Eine Java-Anwendung zeigt alles live an und steuert das Schloss aus der Ferne.',
    'Der größte Teil der Arbeit steckte in der gemeinsamen Sprache der drei Programme: Nachrichtenformat, Fehlerbehandlung und UML-Diagramme. Ich habe gelernt, die Regeln eines Austauschs festzulegen, bevor ich Code schreibe.',
  ],
  'stack' => [4 => 'Serielle Verbindung'],
  'gallery' => [
    'Die Anzeige des Briefkastens, wenn er leer ist.',
    'Die Serverkonsole bei der Vorführung: Der Öffnungsbefehl kommt vom Telefon.',
    'Die Architektur: Briefkasten, Server und App.',
    'Die Fernentriegelung, Nachricht für Nachricht.',
    'Der Entwurf der Android-App.',
    'Das Format der ausgetauschten Nachrichten.',
  ],
],

'pentest' => [
  'title' => 'Methodik von Penetrationstests',
  'summary' => 'Erkundung, Auflistung der Dienste und Durchprobieren von Passwörtern, in einem abgeschotteten Netz.',
  'period' => 'Semester 3',
  'role' => 'Einzelprojekt',
  'story' => [
    'Penetrationstests habe ich mit Kali Linux kennengelernt, in einer abgeschotteten Testumgebung.',
    'Alles drehte sich um die Methode: das Ziel festlegen, es erkunden, die sichtbaren Dienste auflisten und dann versuchen, durch Ausprobieren vieler Passwörter hineinzukommen.',
    'Das lief parallel zu den Verteidigungsprojekten, und ich fand die Spuren meiner eigenen Angriffe in den Warnungen des Überwachungstools (SIEM) wieder. Den Angriff selbst durchgeführt zu haben, hilft mir, wenn ich auf der Verteidigungsseite stehe.',
  ],
  'stack' => [1 => 'Aufklärung'],
  'gallery' => [
    'Die Schritte, vom Rahmen bis zur Auswertung der Alarme.',
  ],
],

'playlists' => [
  'title' => 'Playlist-Verwaltung',
  'summary' => 'Eine kleine Web-App in Python und MySQL, die Titel nach Genre sortiert und Playlists erstellt.',
  'period' => 'Semester 2',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe eine Web-App in Python entwickelt, um einen Titelkatalog zu verwalten und Playlists nach Genre zu erstellen. Die Daten liegen in einer MySQL-Datenbank.',
    'Zuerst habe ich die Tabellen der Datenbank und ihre Verbindungen gezeichnet, dann ein Skript geschrieben, das die Datenbank anlegt und den Katalog aus einer CSV-Datei einliest. Auf einem frischen Rechner reicht ein einziger Befehl.',
    'Zwei Gewohnheiten nehme ich mit: den Datenzugriff von der Oberfläche trennen und eine Installationsanleitung schreiben, die klar genug ist, dass jemand anderes alles ohne mich neu aufbauen kann.',
  ],
  'gallery' => [
    'Die Statistikseite: 100 Titel, nach Genre aufgeteilt.',
    'Die vier Tabellen der Datenbank und ihre Beziehungen.',
  ],
],

'wifi-campus' => [
  'title' => 'WLAN-Untersuchung auf dem Campus',
  'summary' => 'Signalmessungen, Berechnungen und eine Karte der WLAN-Abdeckung des IUT.',
  'period' => 'Semester 1',
  'role' => 'Teamprojekt',
  'story' => [
    'Ich habe echte Verbindungen gemessen, über Funk und über Kabel.',
    'Beim Funk habe ich drei versteckte Zugangspunkte gefunden und die Signalstärke (in dBm) hinter verschiedenen Hindernissen gemessen. Danach habe ich die Abdeckung im UniFi Design Center anhand der Gebäudepläne simuliert.',
    'Meine Messungen stimmten bei 5 GHz mit der theoretischen Berechnung überein, außer in einem Raum, in dem Störungen das Modell verfälschten. Ich nehme daraus mit, dass eine Simulation vor Ort überprüft werden muss. Kabelseitig habe ich eine RS232-Verbindung Bit für Bit am Oszilloskop gelesen.',
  ],
  'stack' => [2 => 'Streckenbudget'],
  'gallery' => [
    'Die Abdeckung eines Zugangspunkts in Raum C008.',
    'Dieselbe Untersuchung in Raum A003.',
  ],
],

'infra-entreprise' => [
  'title' => 'Netzwerkinfrastruktur eines Unternehmens',
  'summary' => 'Ein nach Abteilungen aufgeteiltes Firmennetz, mit der Anleitung zum Wiederaufbau nach einem Ausfall.',
  'period' => 'Semester 1',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe in Cisco Packet Tracer das komplette Netz eines fiktiven KMU mit zehn Arbeitsplätzen aufgebaut.',
    'Es hat vier getrennte Netze (VLANs), eines pro Abteilung, jedes mit einem passend großen Adressbereich. Ein 802.1Q-Routing leitet den Verkehr von einer Abteilung zur anderen, und die Anschlüsse der Rechner sind ohne Wartezeit aktiv (PortFast).',
    'Abgegeben habe ich auch ein Dokument für den Wiederaufbau nach einem Ausfall: eine Anleitung Schritt für Schritt, samt Befehlen. Diese Art Dokument wurde in fast allen folgenden Projekten wieder verlangt.',
  ],
  'stack' => [4 => 'IP-Adressierung'],
  'gallery' => [
    'Vier VLANs, eines pro Abteilung.',
    'Der Verkabelungsplan: Verwaltung, Marketing und Kundendienst.',
    'Die Räume der Entwicklung.',
  ],
],

'sites-clients' => [
  'title' => 'Websites für Kunden',
  'summary' => 'Für Kunden entworfene und betreute Websites, darunter die von RS Event\'s, einem Pyrotechnik- und Eventunternehmen.',
  'period' => 'Seit 2025',
  'role' => 'Konzept, Umsetzung, Pflege',
  'story' => [
    'Ich entwerfe und baue Websites für echte Kunden. Die erste, die online ist, gehört RS Event\'s, einem Pyrotechnik- und Eventunternehmen.',
    'Die Website zeigt die Leistungen, die Galerie und die Kontaktdaten und passt sich an Smartphone wie Desktop an.',
    'Danach kümmere ich mich um die laufende Pflege: Inhalte, Bilder, Suchmaschinenoptimierung. Weitere Websites sind in Arbeit.',
    'Hier nimmt der Kunde das Ergebnis ab, mit eigenen Fristen und Änderungswünschen.',
  ],
  'gallery' => [
    'Die Leistungsseite der Website.',
    'Die Startseite auf dem Handy.',
  ],
],

'homelab' => [
  'title' => 'Homelab: lokale KI auf einem Dell Optiplex',
  'summary' => 'Ein Dell Optiplex mit Debian 13, auf dem Sprachmodelle, Wikipedia offline und meine Laborwerkzeuge laufen. Erreichbar ist er nur über Tailscale.',
  'period' => 'Seit Dezember 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Ausgangspunkt ist ein Dell Optiplex 7040: ein Core i5-6500, 8 GB RAM auf einem einzigen Riegel, eine 256-GB-SSD und keine Grafikkarte. Ich wollte wissen, welche lokale KI auf so einer Maschine läuft.',
    'Der Server läuft mit Debian 13. Die Firewall lehnt alle eingehenden Verbindungen ab, außer denen von Tailscale, meinem privaten Netz, und einem SSH-Notzugang von zu Hause. Kein Dienst ist aus dem Internet erreichbar.',
    'Ollama lädt immer nur ein Modell und nimmt es nach fünf Minuten wieder aus dem Speicher, sonst ist dieser schnell voll. Ich habe bei vier komprimierten Modellen (Format Q4) die Zeit gestoppt. Ein Modell mit 3 Milliarden Parametern schreibt 7,5 bis 7,9 Tokens, also Wortstücke, pro Sekunde. Eines mit 7 Milliarden kommt nur auf 3,5. Ich spreche mit ihnen über Open WebUI. Kiwix liefert mir die französische Wikipedia offline, eine Datei von 55 GB.',
    'Einiges hat gehakt. Die Modelle ließen sich nicht herunterladen, weil Ollama eine bestimmte Art von Netzadressen (NAT64) ablehnt: Ich habe sie direkt geholt und geprüft, dass jede Datei unversehrt war. Ohne Grafikkarte dauerte ein erzeugtes Bild 24 Sekunden, bei zu schwachem Ergebnis, also habe ich das Werkzeug deinstalliert. Ein Programm für die Suche in öffentlichen Quellen (OSINT) antwortete nicht mehr, als sein KI-Anbieter schloss. Ich habe es an das lokale Ollama angeschlossen, mit einer Firewall-Regel nur für sein Netz.',
    'Ein selbst gebautes Dashboard zeigt den Zustand jedes Dienstes und den Verlauf von Speicher, Prozessor und Festplatte. Die Werkzeuge für Penetrationstests starten nie von allein: Ich starte sie von Hand, gegen meine eigenen Rechner. Bei 8 GB Speicher nimmt jeder neue Dienst einem anderen Platz weg. Deshalb notiere ich jede Änderung zusammen mit dem Befehl, der sie rückgängig macht.',
  ],
  'gallery' => [
    'Mein Dashboard: Speicher, Prozessor, Festplatte und der Platzbedarf jedes Werkzeugs.',
    'Die Dienste der Maschine und die gemessenen Geschwindigkeiten.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, ein Bot für Gebrauchtanzeigen',
  'summary' => 'Ein Bot, der Vinted, eBay und Leboncoin beobachtet, jede Anzeige mit bis zu 100 Punkten bewertet und per Discord, iPhone und Mail meldet.',
  'period' => 'Seit Oktober 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich suchte gebrauchte Hardware, ohne meine Abende auf Anzeigenseiten zu verbringen. Bevor ich eine Zeile schrieb, habe ich jede Seite live getestet. Der alte Zugang von Vinted für Programme (die API) antwortet nicht mehr, was die meisten bestehenden Projekte lahmlegt. Leboncoin zeigt schon bei der ersten Anfrage ein Captcha.',
    'Also habe ich meinen eigenen Bot geschrieben, statt einen zu übernehmen. Er nutzt die interne API von Vinted und die offizielle von eBay. Bei Leboncoin umgehe ich nichts: Der Bot liest in meinem Postfach die offiziellen Benachrichtigungen der Seite.',
    'Bestehende Projekte reagieren auf Stichwörter. Ich wollte eine Meinung zum Preis. Der Bot vergleicht die Anzeige mit dem mittleren Preis (Median) desselben Modells, berechnet aus den bereits gesehenen Anzeigen. Ist sie mehr als 60 % billiger, sinkt die Note: Eine zu schöne Anzeige ist häufiger Betrug als ein Schnäppchen. Auch die Bewertung des Verkäufers, die Beschreibung, die Fotos und das Alter der Anzeige zählen.',
    'Der Bot läuft rund um die Uhr auf meinem VPS, einem gemieteten Server. Er meldet sich je nach Note über drei Kanäle: Discord ab 55, eine Mitteilung auf dem iPhone ab 70, eine Mail ab 85. Er meldet, er kauft nichts.',
    'Die Grenzen stehen im README. Die Vinted-API kann sich ohne Vorwarnung ändern, deshalb notiert der Bot den Fehler, statt so zu tun, als gäbe es keine Anzeigen. Ein einfacher Tippfehler genügt, um die Stichwortlisten zu täuschen: In den Tests rutschte eine Anzeige für gesperrte Hardware wegen eines Buchstabens zu viel durch.',
  ],
  'gallery' => [
    'Die Note des Bots für drei Beispielanzeigen, mit den Gründen.',
    'Der Weg einer Anzeige, von der Quelle bis zur Meldung.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: Werbung entfernt und Startbildschirm angepasst',
  'summary' => 'Ein Android-11-Fernseher ohne Werbung, ohne ihn zu entsperren, mit einem Open-Source-Startbildschirm, den ich in Java erweitert habe.',
  'period' => 'Dezember 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Der Familienfernseher, ein Continental Edison 4K mit Android 11, zeigte schon auf dem Startbildschirm Werbung und Empfehlungen. Meine Vorgaben: nicht entsperren (kein Root), das System nicht ersetzen, alles rückgängig machen können und nichts kaputt machen, was die Familie nutzt.',
    'Ausgangspunkt war CleanYourTV, ein Open-Source-Projekt (MIT-Lizenz), das den Fernseher per WLAN mit ADB steuert, dem Diagnosewerkzeug von Android. Der Grundcode ist nicht von mir. Störende Apps werden deaktiviert, nie deinstalliert: acht insgesamt, mit einer Sicherung vor der ersten Änderung und einem Skript, das alles zurücksetzt.',
    'Ein Zwischenfall hielt mich auf. Der Fernseher fiel auf einen Notfall-Startbildschirm zurück, und das Skript machte alles rückgängig. Die Ursache: Das WLAN war von genau der App gespeichert worden, die ich deaktivieren wollte. Ohne sie wäre das WLAN weg gewesen und damit mein Zugang zum Fernseher. Ich habe das Netz vom Fernseher vergessen lassen und neu eingegeben, damit es nicht mehr an dieser App hing. Nach einer Prüfung ging es weiter.',
    'Meine Ergänzungen am Startbildschirm, in Java: eine Galerie mit Hintergrundbildern und Vorschau, eine Textfarbe, die sich der Helligkeit des Hintergrunds anpasst, und ein Player für Videos in Endlosschleife. Die App verlangt keinen Netzzugriff und ist kleiner als 640 KB. Für die Bildschirmfreigabe von Windows aus habe ich den veröffentlichten Code und die Berechtigungen jedes Kandidaten gelesen und die nicht bewährten aussortiert.',
    'Am Ende ist der Diagnosezugang abgeschaltet, und ein Skript prüft, dass sein Eingang (Port 5555) geschlossen ist. Offen im Netz hätte er alles andere zunichtegemacht.',
  ],
  'gallery' => [
    'Vorher: der Google-TV-Startbildschirm mit beworbenen Inhalten.',
    'Vorher: Reihen von Empfehlungen unter dem Startbildschirm.',
    'Nachher: nur Uhrzeit, Einstellungen und Apps.',
    'Die von mir ergänzte Hintergrundgalerie mit Vorschau.',
    'Das Endlosvideo im Vollbild.',
  ],
],

'iptv-recyclage' => [
  'title' => 'Audit einer ausgedienten IPTV-Box',
  'summary' => 'Eine Android-Box, die mir gehört, in meinem Netz getestet und dann zerlegt: eine für alle offene Dateifreigabe, und Linux wartet noch auf einen Adapter.',
  'period' => 'Seit Oktober 2026',
  'role' => 'Privates Projekt, eigene Hardware',
  'story' => [
    'Zu Hause lag eine IPTV-Box mit abgelaufenem Abo herum. Sie startet und verbindet sich mit dem WLAN, aber ihre App erreicht ihr Portal nicht mehr. Es ist meine eigene Hardware, getestet in meinem eigenen Netz. Ich habe daraus eine Übung gemacht.',
    'Ein vollständiger Netzwerkscan (nmap) zeigt nur zwei offene Ports, die der Dateifreigabe. Dahinter läuft ein Samba von 2011 (3.5.11), beschränkt auf eine alte Protokollversion (SMBv1), ohne Signatur und mit Gastzugang. Ich konnte auf dem Speicher einen Ordner anlegen, ohne ein Passwort einzugeben. Jedes Gerät im lokalen Netz kann dort also lesen und schreiben.',
    'Ich wollte eine App installieren, indem ich sie über diese Freigabe ablege. Die Datei kommt an, aber das System der Box bietet keine Möglichkeit, sie zu installieren: kein Diagnosezugang, keine Entwickleroptionen. Also habe ich die Box geöffnet. Der Prozessor ist ein HiSilicon Hi3798M V100, mit 4 GB internem Speicher.',
    'Linux darauf zu installieren ist auf dem Papier möglich. Eine fertige Version gibt es nicht, und ein Startschutz kann alles blockieren. Um das herauszufinden, muss ich die Meldungen lesen, die die Box beim Start über ihre serielle Schnittstelle sendet: Ich warte noch auf den passenden USB-Adapter. Inzwischen habe ich aufgeschrieben, was der Hersteller an der Freigabe hätte beheben müssen.',
  ],
  'gallery' => [
    'Was die Prüfung ergab und wie es weitergeht.',
  ],
],

'ccna-trainer' => [
  'title' => 'CCNA1 Trainer, mein Lernwerkzeug für CCNA 1',
  'summary' => 'Ein Lernspiel, aus meinen Notizen erzeugt: 539 Multiple-Choice-Fragen, ein simuliertes Cisco-Terminal und Subnetz-Übungen, ohne Installation.',
  'period' => 'September 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich musste bis September CCNA 1 wiederholen, und meine Kursnotizen lagen in meinem Obsidian-Vault. Durchlesen reichte mir nicht, ich brauchte Fragen.',
    'Aus diesen Notizen habe ich ein Übungsspiel gebaut: 539 Multiple-Choice-Fragen, die sechs Checkpoints, eine Probeprüfung, Merkblätter, praktische Übungen, ein simuliertes Cisco-Terminal, Berechnungen zu Teilnetzen und IPv6 sowie drei 3D-Minispiele. Karteikarten (Leitner-Methode) bringen den Stoff in Abständen wieder.',
    'Alles steckt in einer einzigen HTML-Datei, die sich im Browser öffnet, ohne Installation. Sie wird mit dem Vault synchronisiert und liegt damit auf meinen beiden Rechnern. Der Fortschritt dagegen lebt im Browser und wandert nicht mit der Datei. Ich habe einen Export und Import als JSON ergänzt, um ihn mitzunehmen.',
    'Eine Grenze bleibt: Das Spiel nach einer Änderung der Notizen neu zu erzeugen braucht Python und einen separaten Arbeitsordner. Die fertige Datei kommt allein zurecht.',
  ],
  'gallery' => [
    'Das simulierte Cisco-Terminal mit seinen Zielen.',
    'Ein 3D-Minispiel: einen Adressblock aufteilen.',
  ],
],

't-dongle-s3' => [
  'title' => 'LilyGO T-Dongle S3: BadUSB-Demos',
  'summary' => 'Ein programmierbarer USB-Stick, der die Gefahr falscher Sticks (BadUSB) zeigt, gesteuert über eine Webseite.',
  'period' => 'Seit November 2026',
  'role' => 'Privates Projekt, für die Lehre',
  'story' => [
    'Der T-Dongle S3 von LilyGO ist ein USB-Stick rund um einen ESP32-S3-Chip, mit kleinem Bildschirm, LED und microSD-Leser. Er kann sich dem Computer gegenüber als Tastatur ausgeben: So funktioniert ein BadUSB.',
    'Ich nutze ihn für Vorführungen zur Aufklärung mit FleaByte, einer freien Software. Gesteuert wird er über eine Webseite, ohne Internet, mit Tippskripten (DuckyScript) und einer auf AZERTY eingestellten Tastatur. Das Demo-Skript öffnet den Editor und schreibt eine Nachricht hinein, nichts Zerstörerisches.',
    'Jeder Test läuft auf meinem eigenen Rechner oder mit schriftlicher Genehmigung (französisches Strafgesetzbuch, Artikel 323-1 ff.).',
    'Wenige Sekunden an einem entsperrten Rechner genügen. Das zeigt die Demo, und deshalb sperrt man die Sitzung, sobald man den Platz verlässt.',
  ],
  'gallery' => [
    'Die Demo: Den Bildschirm zu sperren reicht, um sie zu stoppen.',
  ],
],

'modding-consoles' => [
  'title' => 'Modding von PS Vita und PS4',
  'summary' => 'Nach der Switch Lite zwei weitere Konsolen auf der Werkbank.',
  'period' => 'Laufend',
  'role' => 'Privates Projekt',
  'story' => [
    'Nach dem Modchip der Switch Lite arbeite ich an einer PS Vita und einer PS4.',
    'Bei der PS4 stütze ich mich auf GoldHEN, ein Open-Source-Werkzeug, mit dem selbst geschriebene Apps laufen. Das Repository ist weiter unten verlinkt. Die Arbeit läuft noch: Hardware und Vorgehen beschreibe ich hier, sobald sie fertig ist.',
  ],
  'gallery' => [
    'Der Stand bei jeder Konsole.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip in einer Switch Lite',
  'summary' => 'Ein RP2040-Chip, von Hand in eine Switch Lite gelötet, eine Kopie des Speichers und ein zweites, getrenntes System zum Testen.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe einen Zusatzchip (Modchip) in eine Switch Lite eingebaut, komplett von Hand.',
    'Die PicoFly-Platine ist um einen RP2040-Chip gebaut. Sie wird mit 0,1 mm dünnem Draht, fein wie ein Haar, mit dem Prozessor verbunden. Die Lötstellen sind kleiner als ein Millimeter, und eine einzige schlechte Lötung reicht, damit die Konsole nicht mehr startet.',
    'Die PicoFly-RP2040-Platine habe ich bei AliExpress gekauft.',
    'Als der Chip lief, habe ich den Speicher der Konsole vollständig kopiert und ihre Schlüssel gesichert. Danach habe ich auf einer SD-Karte ein zweites System eingerichtet, getrennt vom ersten (eine emuMMC, mit Atmosphère). Das Originalsystem bleibt unberührt, alle Tests laufen auf dem anderen.',
    'Dabei habe ich gelernt, winzige Teile unter dem Mikroskop zu löten. Und eine Regel behalte ich bei: Was ich am veränderten System mache, darf das Originalsystem nie berühren.',
  ],
  'stack' => [2 => 'Mikrolöten'],
  'gallery' => [
    'Eine geöffnete Switch, um die Teile zu zeigen (nicht meine eigene Konsole). Fotos: PantheraLeo1359531 und Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'Der RP2040-Chip in Nahaufnahme. Foto: Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'Getestet wird auf einer Kopie, das Originalsystem bleibt unberührt.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak eines iPhone 7',
  'summary' => 'Der Jailbreak eines iPhone 7 mit Dopamine, ohne sein System anzutasten, und was Cydia abgelöst hat.',
  'role' => 'Persönliches Projekt',
  'story' => [
    'Ich habe ein altes iPhone 7 gejailbreakt, also die Beschränkungen von Apple aufgehoben, und zwar mit Dopamine, einem Open-Source-Werkzeug von opa334.',
    'Dopamine verändert das System des iPhones nicht: Es legt seine Dateien getrennt ab (man spricht von einem Rootless-Jailbreak). Nach jedem Neustart muss man es aus seiner App erneut starten. Es unterstützt das iPhone 7 (A10-Chip) mit iOS 15, der letzten großen Version für dieses Telefon.',
    'Jahrelang war Cydia, die App von Jay Freeman (saurik), der Laden für iPhone-Anpassungen, die sogenannten Tweaks. Rootless-Jailbreaks nutzen Sileo oder Zebra, die sie aus Online-Katalogen installieren.',
    'Dabei habe ich gesehen, wie iOS sich schützt: Jede App ist in ihrem eigenen Bereich eingesperrt, Code muss signiert sein, und der Systemteil ist versiegelt. Deshalb schreibt ein neuerer Jailbreak dort nichts hinein.',
  ],
  'stack' => [3 => 'Rootless-Jailbreak'],
  'links' => [1 => 'Offizielle Dopamine-Seite', 2 => 'Cydia, von saurik'],
  'gallery' => [
    'Ein Rootless-Jailbreak lässt das System unverändert.',
  ],
],

'jellyfin' => [
  'title' => 'Jellyfin-Server',
  'summary' => 'Ein alter PC als Film- und Serienserver für die Familie, aus der Ferne über eine verschlüsselte Verbindung erreichbar.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe einen alten PC zum Medienserver für zu Hause umfunktioniert, vor allem, um keine Abos mehr zu bezahlen.',
    'Jellyfin läuft unter Linux. Davor nimmt Nginx die Verbindungen von außen an und verschlüsselt sie per HTTPS. Der PC wandelt Videos mit Hardwarebeschleunigung laufend um, passend zur Verbindung. In der Familie hat jeder ein eigenes Konto.',
    'Dabei habe ich gelernt, einen zu Hause betriebenen Dienst von außen erreichbar zu machen, mit einem vorgeschalteten Server (einem Reverse Proxy).',
  ],
  'gallery' => [
    'Der Server, zu Hause und von unterwegs.',
  ],
],

'nvr' => [
  'title' => 'Videorekorder für zu Hause',
  'summary' => 'Ein Rekorder zu Hause für meine TAPO-Kameras, aus der Ferne per VPN einsehbar.',
  'role' => 'Privates Projekt',
  'story' => [
    'Einen weiteren alten PC habe ich zum Videorekorder für meine Kameras gemacht.',
    'Die TP-Link-TAPO-Kameras schicken ihr Bild an einen PC mit Linux Mint (RTSP-Stream). Bash-Skripte nehmen durchgehend auf und ersetzen die ältesten Dateien, damit die Festplatte nicht vollläuft. Alles bleibt zu Hause, nie in einer Cloud.',
    'Ich sehe mir die Kameras per VPN an, ohne am Router einen Port zu öffnen, und behalte alles selbst in der Hand.',
  ],
  'gallery' => [
    'Die Aufzeichnung und der Zugriff per VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Aufbereitung eines ThinkPad T480s',
  'summary' => 'Ein aufgearbeiteter gebrauchter Laptop, beim Einschalten wahlweise mit Linux oder Windows.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe ein gebrauchtes ThinkPad T480s gekauft und selbst neu aufgebaut.',
    'Ich habe ihn komplett zerlegt, den Speicher auf 16 GB erweitert, eine 512-GB-SSD eingebaut und den internen Akku ersetzt. Danach habe ich Linux Mint und Windows 11 nebeneinander installiert: Beim Start wähle ich aus.',
    'Es ist mein Rechner für jeden Tag. Seitdem wähle und tausche ich Komponenten selbst.',
  ],
  'gallery' => [
    'Die getauschten Teile und die beiden Systeme.',
  ],
],

'ce-site' => [
  'title' => 'Wie diese Website entstand',
  'summary' => 'Ein PHP-Portfolio in sechs Sprachen, mit einem Schreibtisch im macOS-Stil, einem Startbildschirm im iOS-Stil und meinem privaten Bereich.',
  'period' => 'Seit 2025',
  'role' => 'Privates Projekt',
  'story' => [
    'Diese Website habe ich in PHP geschrieben, ohne fertiges Framework: Die Dateien gehen unverändert zu IONOS, meinem Hoster. Es gibt sie in sechs Sprachen, und ein Skript verweigert die Veröffentlichung, solange eine Übersetzung fehlt.',
    'Die Startseite ist ein Desktop im Stil von macOS: eine Menüleiste, ein Dock mit Vergrößerung und Fenster, die man verschiebt und mit dem Trichtereffekt im Dock ablegt. Auf dem Smartphone wird daraus ein iOS-Home-Bildschirm mit zwei Seiten, mit der Suche per Wischen nach unten und dem App-Umschalter per Wischen nach oben. Alles ist natives JavaScript; nur der Projektglobus nutzt three.js, und die klassische Website behält GSAP für ihre Animationen.',
    'Hinter „Privater Bereich“ liegt ein passwortgeschütztes Dashboard: Erinnerungen, ein mit dem Stundenplan des IUT abgeglichener Kalender, Notizen, Stellensuche und ein Leser für meinen Obsidian-Vault, verbunden mit GitHub.',
    'Zur Sicherheit: Der Browser führt nur Skripte aus, die ich erlaubt habe (CSP), die Verbindung ist immer verschlüsselt (HSTS), eine Bot-Prüfung schützt das Formular (Cloudflare Turnstile), und kein Geheimnis gelangt in den Browser. Der Code des öffentlichen Teils liegt auf GitHub, ohne Konfigurationsdateien und ohne den privaten Bereich.',
    'Ich nutze es jeden Tag und entwickle es laufend weiter.',
  ],
  'gallery' => [
    'Die Desktop-Version am Computer.',
    'Dieselbe Version auf dem Handy.',
    'Die App mit den Cyber-Notizen.',
    'Die klassische Website.',
  ],
],

'badusb-arduino' => [
  'title' => 'BadUSB mit Arduino',
  'summary' => 'Ein Arduino, der sich als Tastatur ausgibt, um die Gefahr eines unbekannten USB-Sticks zu zeigen.',
  'role' => 'Sensibilisierungs-Workshop',
  'story' => [
    'Das war mein erster Versuch zu diesem Thema, vor dem T-Dongle S3. Aufgebaut habe ich ihn in einer abgeschotteten Testumgebung, für eine Übung zur Aufklärung.',
    'Die Platine gibt sich als Tastatur aus und tippt beim Einstecken von selbst einen vorbereiteten Text. Sie lief nie woanders als auf meinem eigenen Rechner.',
    'Ich wollte zeigen, warum man einen gefundenen USB-Stick nie anschließen sollte. Es ging ebenso um den Angriff wie darum, das Risiko zu erklären.',
  ],
  'stack' => [2 => 'Sensibilisierung'],
  'gallery' => [
    'Der Computer vertraut allem, was sich als Tastatur ausgibt.',
  ],
],

'app-bien-etre' => [
  'title' => 'Wellbeing-App',
  'summary' => 'Eine No-Code-Android-App, die Meditation, Tagebuch und Gewohnheits-Tracking vereint.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe eine No-Code-Android-App für drei Zwecke entworfen: geführte Meditation, ein Tagebuch und Gewohnheits-Tracking mit Statistiken.',
    'Am meisten Arbeit steckt in der Oberfläche im Material Design und in den täglichen Benachrichtigungen, damit die App Lust aufs Wiederkommen macht.',
    'Die tägliche Nutzung war mir wichtiger als die Zahl der Funktionen.',
  ],
  'gallery' => [
    'Die drei Bereiche der App.',
  ],
],

];
