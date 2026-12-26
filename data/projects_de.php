<?php
/* Projets en allemand. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, Erkennungssonde für Netz und WLAN',
  'summary' => 'Eine Sonde, die unbekannte Geräte erkennt, indem sie das kabelgebundene Netz mit dem 2,4-GHz-WLAN abgleicht, ohne Agent auf den Rechnern.',
  'role' => 'Projektleiter, Team aus vier Personen',
  'story' => [
    'Um ein Netz zu schützen, muss man wissen, was gerade daran hängt. Klassische Inventarwerkzeuge sehen nur den angemeldeten Bestand, weil sie einen Agenten brauchen. Ein fremdes Gerät hat keinen.',
    'AURA baut auf NetAlertX auf, das die Rechner im kabelgebundenen Netz erkennt, und ergänzt, was fehlt: WLAN-Mitschnitt mit einer Kismet-Sonde auf einem Raspberry Pi, Abgleich beider Quellen, eine Karte des Standorts und Alarme.',
    'Vier Demo-Szenarien bestimmen das Projekt: ein unbekanntes Gerät wird angeschlossen, ein fremder WLAN-Zugangspunkt wird per SNMP bis zu seinem Switch-Port zurückverfolgt, ein Handy-Hotspot leitet Verkehr an der Firewall vorbei, und ein nicht angemeldeter Switch zeigt mehrere MAC-Adressen hinter einem Port.',
    'Ich leite das Team und baue das Überwachungs-Dashboard: eine FastAPI-API, eine SQLite-Datenbank, Topologie, Zeitleiste, Konten und ein Anmeldeprotokoll. Seit Version 3.1 lösen fünf fehlgeschlagene Anmeldungen in Folge einen Vorfall für die Administratoren aus.',
    'Vier Personen ein Jahr lang zu leiten, lehrt mich so viel wie der Code: Arbeit in Pakete aufteilen, ein Änderungsprotokoll führen, vor dem Zusammenführen testen (bisher über 200 automatische Tests) und die Arbeit vor einer Jury präsentieren.',
  ],
  'links' => [0 => 'Projektwebsite'],
],

'kifaitoo-windows' => [
  'title' => 'Windows-Netzwerk an zwei Standorten',
  'summary' => 'Eine Active-Directory-Domäne über zwei Gebäude, mit redundantem DNS und DHCP.',
  'period' => '5. Semester',
  'role' => 'SAÉ-Projekt',
  'story' => [
    'Die fiktive Firma Kifaitoo nutzt zwei Gebäude, Barnave und Alpes. Ich habe den Adressraum per VLSM aufgeteilt, ein Subnetz pro Abteilung, und die beiden Standorte über zwei Windows-Router mit statischen Routen verbunden.',
    'Zwei Domänencontroller mit Windows Server 2025 übernehmen Verzeichnisdienst und DNS. DHCP ist zu je 50 % auf die beiden Server verteilt: Fällt einer aus, übernimmt der andere den gesamten Dienst. Active-Directory-Standorte leiten jeden Rechner zum Controller im eigenen Gebäude.',
    'Die Ordnerrechte folgen der AGDLP-Methode, und Benutzer sehen nur die Ordner, auf die sie Zugriff haben. Zwei Gruppenrichtlinien schränken Systemsteuerung und Papierkorb ein.',
    'Die Absicherung gehörte nicht zur Aufgabe: Die Windows-Firewall ist auf Servern und Routern deaktiviert. Im Produktivbetrieb dürften nur die nötigen Ports offen sein (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'Die beiden Gebäude, ihre Abteilungen und die replizierenden Server.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Virtualisierte Web-Infrastruktur',
  'summary' => 'Vier Debian-VMs auf XCP-ng: Gateway, WordPress, Nextcloud und Backup-Server.',
  'period' => 'Semester 5',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe vier Debian-VMs in der XCP-ng-Cloud des IUT aufgesetzt: ein Gateway als Firewall und Reverse Proxy, ein WordPress, ein Nextcloud und einen Backup-Server.',
    'Das Gateway routet zwischen dem WAN und dem internen Netz mit NAT über nftables. Den internen VMs habe ich bewusst den direkten Internetzugang genommen und verwalte sie über einen SSH-Sprung mit Schlüssel.',
    'Die Netzwerkkonfiguration ging bei jedem Neustart verloren, weil ifupdown und NetworkManager in Konflikt standen. Seitdem läuft bei mir nur noch ein Netzwerkmanager pro Maschine.',
  ],
  'gallery' => [
    'Nur eine Maschine ist erreichbar, die anderen bleiben im internen Netz.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: zwei Windows-Standorte auf Proxmox',
  'summary' => 'Zehn VMs auf einem einzigen Proxmox: Zentrale und Niederlassung über einen IPsec-Tunnel verbunden, Active Directory auf Server Core, DFS-Freigaben und ein Bastion-Host für die Administration.',
  'period' => '5. Semester',
  'role' => 'Arbeit im Zweierteam',
  'story' => [
    'Die Aufgabe war, das Informationssystem einer fiktiven Firma, ACME.inc, mit Zentrale und Niederlassung aufzubauen. Alles läuft auf einem einzigen Proxmox-9.2-Host, insgesamt zehn VMs. Ich habe es im Zweierteam umgesetzt.',
    'Jeder Standort hat seine eigene pfSense und seine VLANs. Die beiden Firewalls sind über einen IPsec-IKEv2-Tunnel mit VTI-Schnittstelle verbunden, gefiltert wird pro Schnittstelle. Beide Domänencontroller laufen als Windows Server Core: kein Desktop, verwaltet wird per PowerShell von einem Bastion-Host aus, über WinRM.',
    'Die Freigaben liegen in einem DFS-Namespace und werden zwischen den Standorten repliziert. Die Berechtigungen folgen dem AGDLP-Prinzip. Wir haben sie mit vier Testkonten geprüft, von einem Arbeitsplatz in der Zentrale und einem in der Niederlassung: Jedes Konto hat genau die vorgesehenen Zugriffe. Dazu kommen GPOs, LAPS für das lokale Administratorkonto, erzwungene SMB-Signierung, das Sammeln der Sicherheitsprotokolle, ein Veeam-Job, der den Dateiserver sichert, und eine Härtungsübersicht nach den Leitfäden der ANSSI.',
    'Einiges hat gehakt. Windows hatte sich auf die falsche Platte installiert, die wir vergrößern und mit diskpart neu partitionieren mussten. Die automatische Eingabe in der noVNC-Konsole verlor bei AZERTY-Belegung die Großbuchstaben, also haben wir die Befehle von Hand getippt. Der Bastion-Host startete nicht mehr, bis wir die CPU-Einstellung der VM korrigiert hatten.',
    'Stand am 11. Dezember, dem Tag der Vorführung: Die beiden Controller replizieren, und die Freigaben sind von beiden Seiten des Tunnels erreichbar. Drei Punkte sind noch offen: der zweite DFS-Stamm (dynamisches RPC ist zwischen den Standorten gesperrt), die RSAT-Werkzeuge auf dem Bastion-Host mangels Internetzugang und die Snapshots der VMs. Ich habe einen Testplan Maschine für Maschine geschrieben, mit dem erwarteten Ergebnis jedes Befehls. Daran haben wir uns bei der Vorführung gehalten.',
  ],
  'gallery' => [
    'Zentrale und Filiale, verbunden über einen IPsec-Tunnel.',
  ],
],

'durcissement-linux' => [
  'title' => 'Härtung von Debian-Servern',
  'summary' => 'Vier Praktika auf Debian-VMs: GRUB, ein mit LUKS verschlüsseltes Volume, SSH, nftables-Firewall, Port-Knocking, PKI und AppArmor.',
  'period' => '5. Semester',
  'role' => 'Praktikumsreihe',
  'story' => [
    'Vier Termine nach demselben Prinzip: von Debian-Servern in Standardinstallation ausgehen und die Türen eine nach der anderen schließen. Alles läuft in VirtualBox, mit einem Reverse-Proxy, einem Webserver, einem Backup-Server und einem Bastion-Host.',
    'Zuerst Bootvorgang und Platte: ein Passwort für GRUB, LVM-Volumes, dann /var auf ein mit LUKS verschlüsseltes Volume verschoben. Danach die Konten: Passwortrichtlinie, delegiertes sudo, SFTP in einem Chroot eingesperrt, Ressourcenlimits und ein zweiter Faktor per TOTP für SSH.',
    'Im Netz verwirft die nftables-Firewall alles von außen, ohne zu antworten. Die SSH-Ports bleiben geschlossen und öffnen sich erst nach einer Port-Knocking-Sequenz. Diese Sequenz habe ich anschließend in einem tcpdump-Mitschnitt wiedergefunden: Sie wird im Klartext übertragen. Port-Knocking versteckt den Dienst, es authentifiziert ihn nicht, der SSH-Schlüssel bleibt dahinter also Pflicht.',
    'Der letzte Termin zentralisiert die Logs mit rsyslog, baut eine zweistufige OpenSSL-PKI mit Sperrung auf und sperrt Apache mit AppArmor ein. Das Apache-Profil, das die Aufgabe voraussetzte, gab es auf meinem Debian nicht. Ich habe es von Hand geschrieben.',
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
  'summary' => 'Linux- und Windows-Hosts mit Nagios und dem NCPA-Agenten überwacht, danach ein Cisco-Switch per SNMP mit einem Alarm auf einen Trap.',
  'period' => '5. Semester',
  'role' => 'Praktikumsreihe',
  'story' => [
    'Erstes Praktikum: Ein Nagios Core auf Debian 13 soll einen Linux-Client, einen Windows-Client, das Gateway sowie DNS und DHCP des Raums überwachen. Die gelieferte Host-Vorlage war unvollständig. Die Hosts blieben grau, bis ich den Prüfbefehl ergänzt hatte.',
    'DNS und DHCP werden über ihren Dienst geprüft, nicht per Ping. Den Befehl check_dns gab es nicht, also habe ich ihn definiert. Der Windows-Client blockierte Ping: Sein Zustand läuft über den NCPA-Agenten, der auch CPU, Speicher und Platte meldet. Am Ende überwacht Nagios 8 Hosts und 15 Dienste, mit einer Netzwerkkarte.',
    'Zweites Praktikum: Centreon und ein Cisco-2960-Switch, per SNMP v2c abgefragt, mit einem Dienst pro Schnittstelle. Dazu habe ich eine passive Überwachung eingerichtet. Fragt jemand den Switch mit einer falschen Community ab, sendet er einen Trap, der Dienst wird kritisch und das Log nennt die Adresse des Absenders.',
    'Zwei Störungen haben Zeit gekostet. Die Centreon-VM bekam hinter dem Switch keine Adresse mehr: Ich habe ihr eine feste IP gegeben. Die Prüfungen liefen nach einer Uhrabweichung von einer Stunde nicht mehr: Die Dienste mussten neu gestartet werden.',
    'In Wireshark ist die SNMP-v2c-Community im Klartext lesbar. Im Produktivbetrieb braucht es SNMPv3 mit Authentifizierung und Verschlüsselung sowie eine Liste erlaubter Adressen. Dashboard und Mail-Benachrichtigungen waren optional, ich habe sie nicht umgesetzt.',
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
  'summary' => 'Aufklärung, Enumeration und Knacken von SIP-Passwörtern an einem FreePBX im Praktikum, danach Härtung und erneuter Test. Alles in einem isolierten Netz.',
  'period' => '5. Semester',
  'role' => 'Zweierteam',
  'story' => [
    'Das Praktikum macht uns zu Auditoren: Eine fiktive Firma lässt ihr FreePBX 17 prüfen. Alles findet in einer isolierten Praktikumsumgebung ohne Weg ins Internet statt, mit einer angreifenden VM und einer Ziel-VM. Dieses FreePBX hatten wir im Praktikum davor aufgebaut: Nebenstellen, Voicemail, Sprachmenü und SRTP-Verschlüsselung.',
    'Die Aufklärung findet den Server in Sekunden, samt Version, wegen des User-Agent-Headers. Die Enumeration der Nebenstellen liefert nichts. Asterisk 22 nutzt nur noch PJSIP, und das antwortet für eine vorhandene und eine unbekannte Nebenstelle gleich. Die Aufgabe zielte auf das alte chan_sip, also haben wir dokumentiert, warum der Angriff scheitert.',
    'Die Standardpasswörter waren stark, und fail2ban lief bereits. Für die Vorführung haben wir ein Testkonto absichtlich geschwächt. Sein vierstelliges Geheimnis fällt sofort, ein Wörterbuchwort fällt beim ersten Versuch. Mit diesem Konto meldet sich ein Softphone an und ruft eine andere Nebenstelle an. Das zufällige Geheimnis mit 32 Zeichen hat allen drei Techniken standgehalten.',
    'Auf der Verteidigungsseite: überall starke Geheimnisse, anonyme Anrufe abgeschaltet, fail2ban wieder aktiv. Wir hatten nicht erwartet, dass das Stoppen des fail2ban-Jails es löscht: Wir mussten den ganzen Dienst neu starten, um es zurückzubekommen. Beim erneuten Test wird unsere Adresse beim ersten Versuch gesperrt.',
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
  'summary' => 'Bash-Skripte, die für einen Kunden zwei Umgebungen mit je drei per cloud-init konfigurierten VMs anlegen und wieder löschen.',
  'period' => '5. Semester',
  'role' => 'Arbeit im Zweierteam',
  'story' => [
    'Die Aufgabe: die Infrastruktur eines Kunden mit einem Befehl auf dem OpenStack des IUT bereitstellen und genauso sauber wieder löschen können. Es gibt zwei unabhängige Umgebungen, test und prod. Jede hat einen Proxy, einen Webserver und eine Datenbank unter Debian 13.',
    'Jede Umgebung hat ihr eigenes privates Netz und ihren Router. Die Sicherheitsgruppen setzen das Prinzip der geringsten Rechte um: Nur der Proxy ist von außen erreichbar, der Webserver nimmt nur den Proxy an, und die Datenbank nimmt PostgreSQL nur vom Webserver an. cloud-init installiert die Pakete und legt drei Benutzer an, deren sudo-Rechte je nach Maschine und Umgebung wechseln.',
    'Mein Anteil: die Prüfung der Argumente und der Konfiguration, die Benennung der Ressourcen, das Netz, die Sicherheitsgruppen, die cloud-init-Vorlagen und die Orchestrierung der beiden Skripte. Außerdem habe ich das Repository und die Merges betreut.',
    'Das Skript verweigert den Start, wenn die SSH-Schlüssel nicht eingetragen sind oder die Umgebung schon existiert. Das Löschen lässt sich ohne Fehler wiederholen. Wir haben alles von einem frischen Klon des Repositorys aus nachgespielt. Für einen Teil des Codes haben wir Claude zum Schreiben und Gegenlesen genutzt, und das README sagt das.',
    'Die Dienste sind installiert, nicht konfiguriert: PostgreSQL lauscht nur auf localhost, und nginx zeigt seine Standardseite. Das steht in den Grenzen des README. Im selben Modul habe ich eine Azure-VM auf drei Arten bereitgestellt: über das Portal, über die Kommandozeile und mit einer Bicep-Vorlage.',
  ],
  'gallery' => [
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
    'Das Messverfahren bleibt gleich: ein TCP-Strom von 30 Sekunden mit iperf, dazu an jedem Punkt Signal, Signal-Rausch-Abstand und ausgehandelte Modulation. In 1 m Abstand bei 5 GHz liefert der Cisco rund 70 Mb/s bei ausgehandelten 144 Mb/s. Der nutzbare Durchsatz liegt bei etwa der Hälfte der angezeigten Rate.',
    'Eine Gipskartonwand kostet 9 bis 12 dB. Zwei Clients, die gleichzeitig senden, teilen sich den Durchsatz, sie addieren ihn nicht. Der Wechsel von 20 auf 40 MHz verdoppelt die ausgehandelte Rate, in der Praxis haben wir aber nur 28 % gewonnen.',
    'Beim UniFi ist kein Befehl zu tippen: Der Controller übernimmt den Access Point und schickt ihm seine Konfiguration. Unser Client handelte bei 80 MHz bis zu 866 Mb/s aus, gemessen haben wir nie mehr als 35 Mb/s. Die Grenze lag woanders als in der Funkstrecke. Wir haben sie nicht gefunden.',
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
  'summary' => 'Eine Yeastar-Telefonanlage im Labor aufgebaut und an den SIP-Trunk eines Anbieters angeschlossen, mit geprüften Anrufen in beide Richtungen.',
  'period' => 'November 2026',
  'role' => 'Duales Studium bei AMGCOM',
  'story' => [
    'AMGCOM, mein Ausbildungsbetrieb im dualen Studium, installiert Telefonie und Internetzugänge. Die Firma setzt bereits eine Telefonanlagen-Lösung ein und will wissen, ob Yeastar ihr Angebot ergänzen kann. Ich soll eine Testanlage aufbauen und bis zu echten Anrufen kommen.',
    'Ich habe Yeastar P-Series Software Edition in einer VMware-VM installiert. Die Anlage kommt mit einer festen Adresse, die nicht zum Büronetz passte. Ich habe das NAT-Netz von VMware an ihren Adressplan angepasst, statt das Firmennetz anzufassen.',
    'Nach der Aktivierung der Testlizenz habe ich die Nebenstellen angelegt und ein Softphone registriert, um zu testen, ohne Telefone im Betrieb anzufassen. Der SIP-Trunk des Anbieters registrierte sich nicht: Beim ersten Speichern hatte das Serverfeld einen alten Wert behalten. Außerdem muss die öffentliche Adresse des Standorts beim Anbieter eingetragen sein. Sonst registriert sich der Trunk, aber ausgehende Anrufe gehen nicht durch.',
    'Ein- und ausgehende Anrufe funktionieren, trotz NAT. Offen sind noch die Audioprüfung bei einem langen Anruf, die Tests von Sprachmenü, Warteschlange und Voicemail und danach der schriftliche Vergleich mit der bestehenden Lösung. Diese Arbeit ist die Grundlage meiner Abschlussarbeit im dualen Studium.',
  ],
  'gallery' => [
    'Der Weg eines Anrufs, vom Softphone bis ins Telefonnetz.',
    'Die fünf im Yeastar angelegten Nebenstellen.',
    'MicroSIP, angemeldet auf Nebenstelle 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Ein Informationssystem absichern',
  'summary' => 'Redundanter Firewall-Cluster, fünf DMZs, WAF, PKI und SIEM für eine E-Commerce-Infrastruktur.',
  'period' => 'Semester 4',
  'role' => 'Team aus drei Personen',
  'story' => [
    'Zu dritt haben wir acht VMs aufgebaut, um die Web-Infrastruktur eines Reifenhändlers zu härten.',
    'Der Aufbau besteht aus zwei OPNsense-Firewalls im Cluster mit automatischem Failover, fünf getrennten DMZs, einer ModSecurity-WAF mit den OWASP-Regeln vor den Webservern, einer PKI für Client-Zertifikate und einem Active Directory über LDAPS. Die gesamte Administration läuft über einen Bastion-Host mit Zwei-Faktor-Anmeldung.',
    'Die Überwachung habe ich in Wazuh zusammengeführt, um die Logs von Firewall, WAF und SFTP zu korrelieren und die Integrität der Dateien zu überwachen.',
    'Ich habe gelernt, zuerst eine mehrschichtige Verteidigung zu entwerfen und dann die Werkzeuge auszuwählen.',
  ],
  'gallery' => [
    'Fünf getrennte DMZs hinter zwei redundanten Firewalls.',
    'Die erlaubten Verbindungen und die Logs auf dem Weg zu Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Sicheres Netz über mehrere Standorte',
  'summary' => 'Zentrale und Filialen per IPsec-VPN verbunden, Fernzugriff mit zwei Faktoren, gefiltertes Surfen.',
  'period' => 'Semester 3',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe eine Zentrale per VPN mit ihren Filialen verbunden, für eine Kette, die 90 davon eröffnen will.',
    'Die Zentrale läuft auf OPNsense, die Filialen auf pfSense, verbunden über AES-256-IPsec-Tunnel, mit OpenVPN-Fernzugriff hinter Zwei-Faktor-Anmeldung und einem Squid-Proxy, der das Surfen filtert.',
    'Die Tunnel kamen zwischen OPNsense und pfSense nicht zustande. In den Logs sah ich, dass beide nicht dasselbe Kennungsformat verwendeten; die Lösung war, die Peer-ID per IP-Adresse festzulegen.',
    'Seitdem beginne ich die Fehlersuche bei einem VPN mit den Logs.',
  ],
  'gallery' => [
    'Die Zentrale, die beiden Läden und der Fernzugang.',
  ],
],

'retro-rf' => [
  'title' => 'Reverse Engineering einer Funkfernbedienung',
  'summary' => 'Einen 433-MHz-Rahmen mit softwaredefiniertem Radio mitschneiden, dekodieren und erneut senden.',
  'period' => 'Semester 3',
  'role' => 'Projekt zu zweit',
  'story' => [
    'Zu zweit habe ich mit zwei ADALM-Pluto-SDR-Modulen das Signal einer 433-MHz-Fernbedienung mitgeschnitten, um es zu dekodieren und dann erneut zu senden.',
    'Nach dem Mitschnitt haben wir den Rahmen in Universal Radio Hacker demoduliert, um seinen Aufbau (Präambel, Adresse und Befehl) zu ermitteln, und ihn dann aus GNU Radio erneut gesendet.',
    'Das Senden klappte erst, als wir das EV1527-Protokoll des Bauteils einhielten: Die LED des Empfängers leuchtete auf. Ein fester Code lässt sich also beliebig oft wiederholen.',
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
  'summary' => 'Ein Arduino-Gerät, ein Java-Server und ein Desktop-Client, verbunden über ein eigenes Protokoll.',
  'period' => 'Semester 3',
  'role' => 'Teamprojekt',
  'story' => [
    'Ich habe einen Briefkasten entworfen, der Bescheid gibt, sobald Post da ist.',
    'Ein Arduino Mega trägt die Sensoren für Öffnung und Post sowie ein Servo-Schloss und sendet eine Nachricht über die serielle Verbindung. Ein Java-Server empfängt sie, speichert sie und aktualisiert den Zustand; ein Java-Swing-Client zeigt alles live an und verriegelt den Kasten aus der Ferne.',
    'Der größte Teil der Arbeit galt dem Anwendungsprotokoll, vom Frame-Format bis zur Fehlerbehandlung, und seiner UML-Modellierung. Ich habe gelernt, ein Protokoll zu entwerfen, bevor ich es programmiere.',
  ],
  'stack' => [4 => 'Serielle Verbindung'],
  'gallery' => [
    'Die Architektur: Briefkasten, Server und App.',
    'Die Fernentriegelung, Nachricht für Nachricht.',
    'Der Entwurf der Android-App.',
    'Das Format der ausgetauschten Nachrichten.',
  ],
],

'pentest' => [
  'title' => 'Methodik von Penetrationstests',
  'summary' => 'Aufklärung, Erfassung der Dienste und Brute Force in einem isolierten Labor.',
  'period' => 'Semester 3',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe Pentesting unter Kali Linux kennengelernt, in einer isolierten Testumgebung.',
    'Im Mittelpunkt stand die Methode: das Ziel abgrenzen, die Aufklärung durchführen, die offenen Dienste erfassen und dann einen Zugang per Brute Force testen.',
    'Ich habe es parallel zu den defensiven SAÉ durchgeführt und die Spuren meiner eigenen Angriffe in den SIEM-Meldungen wiedergefunden. Den Angriff selbst durchgeführt zu haben, hilft mir, wenn ich auf die Verteidigungsseite wechsle.',
  ],
  'stack' => [1 => 'Aufklärung'],
  'gallery' => [
    'Die Schritte, vom Rahmen bis zur Auswertung der Alarme.',
  ],
],

'playlists' => [
  'title' => 'Playlist-Verwaltung',
  'summary' => 'Eine Python-Kommandozeilenanwendung auf MySQL, befüllt über einen CSV-Import.',
  'period' => 'Semester 2',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe eine Python-Kommandozeilenanwendung gebaut, um einen Titelkatalog zu verwalten und Playlists auf einer MySQL-Datenbank zusammenzustellen.',
    'Zuerst habe ich das relationale Schema modelliert, dann ein Skript geschrieben, das Datenbank und Tabellen anlegt und den Katalog aus einer CSV-Datei importiert, alles mit einem Befehl auf einem leeren Rechner wiederholbar.',
    'Zwei Gewohnheiten nehme ich mit: den Datenzugriff von der Oberfläche trennen und eine Installationsanleitung schreiben, die klar genug ist, dass jemand anderes alles ohne mich neu aufbauen kann.',
  ],
  'gallery' => [
    'Die vier Tabellen der Datenbank und ihre Beziehungen.',
  ],
],

'wifi-campus' => [
  'title' => 'WLAN-Untersuchung auf dem Campus',
  'summary' => 'Leistungsmessungen, Streckenbudget und Modellierung der Funkabdeckung am IUT.',
  'period' => 'Semester 1',
  'role' => 'Teamprojekt',
  'story' => [
    'Ich habe echte Verbindungen gemessen, über Funk und über Kabel.',
    'Auf der Funkseite habe ich drei versteckte Zugangspunkte gefunden, die Signalstärke in dBm durch verschiedene Hindernisse gemessen und die Abdeckung dann in UniFi Design Center anhand der Gebäudepläne modelliert.',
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
  'summary' => 'VLAN-Segmentierung, 802.1Q-Routing und ein Wiederherstellungsablauf nach einem Ausfall.',
  'period' => 'Semester 1',
  'role' => 'Einzelprojekt',
  'story' => [
    'Ich habe in Cisco Packet Tracer das komplette Netz eines fiktiven KMU mit zehn Arbeitsplätzen aufgebaut.',
    'Es hat vier VLANs, eines pro Abteilung, mit einem Adressplan, der Abteilung für Abteilung bemessen ist, Inter-VLAN-Routing über 802.1Q und PortFast an den Zugangsports.',
    'Zur Abgabe gehört ein Dokument zur Wiederherstellung nach einem Ausfall: eine Schritt-für-Schritt-Anleitung samt Befehlen. Fast jedes spätere Projekt hat ein solches Dokument verlangt.',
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
    'Der Server läuft unter Debian 13. UFW lehnt allen eingehenden Verkehr ab, außer über die Tailscale-Schnittstelle, dazu ein SSH-Notzugang aus dem lokalen Netz. Kein Dienst ist im Internet erreichbar.',
    'Ollama lädt immer nur ein Modell und entlädt es nach fünf Minuten, sonst läuft der Speicher voll. Ich habe vier Q4-quantisierte Modelle gemessen. Ein Modell mit 3 Milliarden Parametern erzeugt 7,5 bis 7,9 Token pro Sekunde, eines mit 7 Milliarden fällt auf 3,5. Open WebUI ist die Oberfläche, und Kiwix liefert die französische Wikipedia offline, eine Datei von 55 GB.',
    'Einiges hat gehakt. Der Download der Modelle scheiterte an NAT64-Adressen, die Ollama ablehnt: Ich bin auf einen direkten Download mit sha256-Prüfung umgestiegen. Die Bilderzeugung auf der CPU brauchte 24 Sekunden pro Bild bei unzureichendem Ergebnis, also habe ich sie deinstalliert. Ein OSINT-Werkzeug im Container antwortete nicht mehr, als sein entfernter KI-Anbieter den Dienst einstellte. Ich habe es an das lokale Ollama angeschlossen, mit einer Firewall-Regel, die auf das Docker-Subnetz begrenzt ist.',
    'Ein Flask-Dashboard zeigt den Zustand jedes Dienstes und einen Verlauf von Speicher, CPU und Platte. Die Pentest-Werkzeuge des Labors starten nie von selbst: Ich starte sie von Hand, gegen meine eigenen Maschinen. Bei 8 GB ist jeder zusätzliche Dienst eine Abwägung. Deshalb notiere ich jede Änderung mit dem Befehl, der sie rückgängig macht.',
  ],
  'gallery' => [
    'Die Dienste der Maschine und die gemessenen Geschwindigkeiten.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, ein Bot für Gebrauchtanzeigen',
  'summary' => 'Ein Bot, der Vinted, eBay und Leboncoin beobachtet, jede Anzeige mit bis zu 100 Punkten bewertet und per Discord, iPhone und Mail meldet.',
  'period' => 'Seit Oktober 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich suchte gebrauchte Hardware, ohne meine Abende auf Anzeigenseiten zu verbringen. Bevor ich eine Zeile schrieb, habe ich jede Plattform live getestet. Die alte Vinted-API lieferte einen 404-Fehler, was die meisten bestehenden Projekte lahmlegt. Leboncoin antwortet schon auf die erste Anfrage mit einem Captcha.',
    'Also habe ich den Bot geschrieben, statt einen zu übernehmen. Vinted läuft über seine interne API, eBay über die offizielle. Bei Leboncoin umgehe ich nichts: Der Bot liest per IMAP die offiziellen Mail-Benachrichtigungen der Plattform.',
    'Bestehende Projekte melden nach Stichwörtern. Ich wollte ein Urteil über den Preis. Die Punktzahl vergleicht die Anzeige mit dem Median der bereits gesehenen Anzeigen desselben Modells, nachdem die Titel normalisiert wurden. Ab 60 % Abschlag sinkt die Punktzahl: Eine zu schöne Anzeige ist häufiger Betrug als ein Schnäppchen. Auch die Bewertung des Verkäufers, die Beschreibung, die Fotos und das Alter der Anzeige zählen.',
    'Der Bot läuft als systemd-Dienst auf meinem VPS. Er hat drei Kanäle und drei Schwellen: Discord ab 55, eine iPhone-Benachrichtigung über ntfy ab 70, eine Mail ab 85. Er meldet, er kauft nichts.',
    'Die Grenzen stehen im README. Die Vinted-API kann sich ohne Vorwarnung ändern, deshalb protokolliert der Bot den Fehler, statt eine leere Liste zurückzugeben. Stichwortlisten scheitern an einem einfachen Tippfehler: In den Tests rutschte eine Anzeige für gesperrte Hardware wegen eines Buchstabens zu viel durch.',
  ],
  'gallery' => [
    'Der Weg einer Anzeige, von der Quelle bis zur Meldung.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: rückgängig machbares Debloat und angepasster Launcher',
  'summary' => 'Ein Fernseher mit Android 11, per ADB von seiner Werbung befreit, ohne Root, mit einem Open-Source-Launcher, den ich in Java erweitert habe.',
  'period' => 'Dezember 2026',
  'role' => 'Privates Projekt',
  'story' => [
    'Der Familienfernseher, ein Continental Edison 4K mit Android 11, zeigte schon auf dem Startbildschirm Werbung und Empfehlungen. Meine Vorgaben: kein Root, nichts geflasht, alles rückgängig machbar, und nichts kaputt machen, was die Familie nutzt.',
    'Ausgangspunkt war CleanYourTV, ein Open-Source-Projekt unter MIT-Lizenz, das den Fernseher per ADB über WLAN steuert. Der Basiscode stammt nicht von mir. Pakete werden deaktiviert, nie deinstalliert: acht insgesamt, mit einer Sicherung vor der ersten Änderung und einem Skript zur Wiederherstellung.',
    'Ein Vorfall hat mich gestoppt. Der Startbildschirm fiel auf eine Wiederherstellungsaktivität zurück, und das Skript machte alles rückgängig. Die Ursache: Das gespeicherte WLAN gehörte dem Paket, das ich deaktivieren wollte. Es abzuschalten hätte das WLAN gekappt und damit ADB. Ich habe das Netz vergessen lassen und neu eingegeben, damit es den Besitzer wechselt, mit dumpsys geprüft und dann weitergemacht.',
    'Meine Ergänzungen am Launcher, in Java: eine Hintergrundgalerie mit Vorschau, eine Textfarbe, die der Helligkeit des Hintergrunds folgt, und ein Videoplayer in Schleife. Der Launcher verlangt keine Netzwerkberechtigung, und die APK bleibt unter 640 KB. Für die Bildschirmfreigabe von Windows aus habe ich Repositorys und Berechtigungen jedes Kandidaten gelesen und die unerprobten aussortiert.',
    'Am Ende ist das Debugging abgeschaltet, und ein Skript bestätigt, dass Port 5555 geschlossen ist. Ein im Netz offenes ADB hätte alles andere zunichtegemacht.',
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
  'summary' => 'Netzwerkaudit und Zerlegung einer Android-Box, die mir gehört: eine schreibbar offene Samba-Freigabe und ein Linux-Reflash, der auf einen UART-Zugang wartet.',
  'period' => 'Seit Oktober 2026',
  'role' => 'Privates Projekt, eigene Hardware',
  'story' => [
    'Zu Hause lag eine IPTV-Box mit abgelaufenem Abo herum. Sie startet und verbindet sich mit dem WLAN, aber ihre App erreicht ihr Portal nicht mehr. Es ist meine eigene Hardware, getestet in meinem eigenen Netz. Ich habe daraus eine Übung gemacht.',
    'Ein vollständiger nmap-Scan zeigt nur zwei offene Ports, die der Dateifreigabe. Dahinter steckt ein Samba 3.5.11 von 2011, das nur SMBv1 spricht, ohne Signierung und mit Gastzugang. Ich habe ohne Anmeldung einen Ordner auf dem Speicher angelegt. Jedes Gerät im lokalen Netz kann dort also lesen und schreiben.',
    'Ich habe versucht, eine App zu installieren, indem ich eine APK über diese Freigabe ablegte. Die Datei kommt an, aber die Firmware bietet keinen Weg, sie zu installieren: kein ADB, keine Entwickleroptionen. Also habe ich die Box geöffnet. Der Prozessor ist ein HiSilicon Hi3798M V100, mit 4 GB eMMC.',
    'Linux darauf zu installieren ist auf dem Papier möglich. Ein fertiges Image gibt es nicht, und ein Secure Boot kann alles blockieren: Das zeigt erst die serielle Schnittstelle. Ich warte auf einen USB-TTL-Adapter mit 3,3 V, um das Bootprotokoll zu lesen. Bis dahin habe ich aufgeschrieben, was der Hersteller an der Freigabe hätte beheben müssen.',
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
    'Aus diesen Notizen habe ich ein Trainingsspiel gebaut: 539 Multiple-Choice-Fragen, die sechs Checkpoints, eine Probeprüfung, Lernkarten, Labs, ein simuliertes Cisco-Terminal, Übungen zu Subnetzen und IPv6 und drei Minispiele in 3D. Leitner-Karten bringen die Begriffe in Abständen zurück.',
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
  'summary' => 'Ein USB-Stick mit ESP32-S3 für BadUSB-Demos zur Sensibilisierung, gesteuert über eine Weboberfläche.',
  'period' => 'Seit November 2026',
  'role' => 'Privates Projekt, für die Lehre',
  'story' => [
    'Der T-Dongle S3 von LilyGO ist ein USB-Stick auf Basis eines ESP32-S3, mit kleinem Bildschirm, einer LED und einem microSD-Leser. Sein USB-OTG-Controller lässt ihn als Tastatur auftreten: die Grundlage eines BadUSB.',
    'Ich nutze ihn für Sensibilisierungs-Demos mit der freien Firmware FleaByte: Offline-Weboberfläche, DuckyScript-Payloads, Tastaturbelegung französisches AZERTY. Der Demo-Payload öffnet den Editor und tippt eine Nachricht, nichts Zerstörerisches.',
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
    'Auf der PS4 setze ich auf GoldHEN, einen Open-Source-Homebrew-Enabler, dessen Repository unten verlinkt ist. Die Arbeit läuft noch: Hardware und Vorgehen beschreibe ich hier, sobald sie abgeschlossen ist.',
  ],
  'gallery' => [
    'Der Stand bei jeder Konsole.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip in einer Switch Lite',
  'summary' => 'RP2040-Modchip per Mikrolöten eingebaut, NAND-Dump und isolierte emuMMC mit Atmosphère.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe einen Modchip in eine Switch Lite eingebaut, komplett von Hand.',
    'Die PicoFly-Platine basiert auf einem RP2040 und wird mit 0,1-mm-Draht an den Testpunkt des Prozessors angeschlossen. Die Lötpads messen Bruchteile eines Millimeters, und eine einzige kalte Lötstelle verhindert den Start der Konsole.',
    'Die PicoFly-RP2040-Platine habe ich bei AliExpress gekauft.',
    'Als der Glitch funktionierte, habe ich die NAND gesichert, die Konsolenschlüssel gespeichert und eine SD-Karte für eine emuMMC partitioniert: Das Originalsystem bleibt auf der einen Seite unangetastet, die veränderte Umgebung liegt auf der anderen.',
    'Mitgenommen habe ich das Mikrolöten unter dem Stereomikroskop und eine Trennungsregel: Nichts, was auf der veränderten Partition passiert, darf je die originale erreichen.',
  ],
  'stack' => [2 => 'Mikrolöten'],
  'gallery' => [
    'Getestet wird auf einer Kopie, das Originalsystem bleibt unberührt.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak eines iPhone 7',
  'summary' => 'Rootless-Jailbreak eines iPhone 7 mit Dopamine, und was Cydia abgelöst hat.',
  'role' => 'Persönliches Projekt',
  'story' => [
    'Ich habe ein altes iPhone 7 mit Dopamine gejailbreakt, einem Open-Source-Jailbreak von opa334.',
    'Dopamine ist rootless und semi-untethered: Es lässt das Systemvolume unberührt, legt seine Dateien getrennt ab und wird nach jedem Neustart aus seiner App erneut gestartet. Es unterstützt das iPhone 7 (A10-Chip) unter iOS 15, der letzten Hauptversion, die dieses Telefon erhalten hat.',
    'Jahrelang war Cydia, die App von Jay Freeman (saurik), der Paketmanager für Tweaks. Rootless-Jailbreaks nutzen Sileo oder Zebra, die Debian-Pakete aus APT-Repositories installieren.',
    'Mitgenommen habe ich, wie iOS das System abschottet, mit Sandbox, Codesignatur und versiegeltem Systemvolume, und warum ein aktueller Jailbreak dort nicht schreibt.',
  ],
  'stack' => [3 => 'Rootless-Jailbreak'],
  'links' => [1 => 'Offizielle Dopamine-Seite', 2 => 'Cydia, von saurik'],
  'gallery' => [
    'Ein Rootless-Jailbreak lässt das System unverändert.',
  ],
],

'jellyfin' => [
  'title' => 'Jellyfin-Server',
  'summary' => 'Ein alter PC als Medienserver, aus der Ferne per HTTPS erreichbar.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe einen alten PC zum Medienserver für zu Hause umfunktioniert, vor allem, um keine Abos mehr zu bezahlen.',
    'Jellyfin läuft unter Linux hinter einem Nginx-Reverse-Proxy, der den Fernzugriff per HTTPS bereitstellt. Ich habe Hardware-Transcoding aktiviert, um den Stream an die Verbindung anzupassen, und getrennte Konten für die Familie angelegt.',
    'Ich habe gelernt, einen selbst gehosteten Dienst über einen Reverse Proxy von außen erreichbar zu machen.',
  ],
  'gallery' => [
    'Der Server, zu Hause und von unterwegs.',
  ],
],

'nvr' => [
  'title' => 'Videorekorder für zu Hause',
  'summary' => 'Ein lokaler NVR für meine TAPO-Kameras per RTSP, abrufbar über ein VPN.',
  'role' => 'Privates Projekt',
  'story' => [
    'Einen weiteren alten PC habe ich zum Videorekorder für meine Kameras gemacht.',
    'Die TP-Link-TAPO-Kameras liefern RTSP-Streams an einen Linux-Mint-Rechner; Bash-Skripte zeichnen sie durchgehend auf und rotieren die Aufnahmen, damit die Festplatte nie vollläuft. Alles bleibt lokal, nie in einer Cloud.',
    'Ich greife per VPN auf die Kameras zu, ohne einen Port am Router zu öffnen, und habe die gesamte Kette selbst in der Hand.',
  ],
  'gallery' => [
    'Die Aufzeichnung und der Zugriff per VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Aufbereitung eines ThinkPad T480s',
  'summary' => 'Ein gebrauchter Laptop, neu aufgebaut, mit Dual-Boot Linux und Windows.',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe ein gebrauchtes ThinkPad T480s gekauft und selbst neu aufgebaut.',
    'Ich habe es komplett zerlegt, 16 GB RAM und eine 512-GB-NVMe-SSD eingebaut und den internen Akku getauscht. Danach habe ich ein Dual-Boot mit Linux Mint und Windows 11 auf GPT eingerichtet, mit den passenden UEFI-Einstellungen.',
    'Es ist mein Rechner für jeden Tag. Seitdem wähle und tausche ich Komponenten selbst.',
  ],
  'gallery' => [
    'Die getauschten Teile und die beiden Systeme.',
  ],
],

'ce-site' => [
  'title' => 'Wie diese Website entstand',
  'summary' => 'Ein PHP-Portfolio ohne Build-Schritt in sechs Sprachen, mit einem Desktop im Stil von macOS, einem Home-Bildschirm im Stil von iOS und meinem privaten Bereich auf MySQL.',
  'period' => 'Seit 2025',
  'role' => 'Privates Projekt',
  'story' => [
    'Ich habe diese Website in PHP ohne Framework und ohne Build-Schritt geschrieben: Die Dateien gehen unverändert zu IONOS. Sie existiert in sechs Sprachen, und ein Skript blockiert die Veröffentlichung, solange eine Übersetzung fehlt.',
    'Die Startseite ist ein Desktop im Stil von macOS: eine Menüleiste, ein Dock mit Vergrößerung und Fenster, die man verschiebt und mit dem Trichtereffekt im Dock ablegt. Auf dem Smartphone wird daraus ein iOS-Home-Bildschirm mit zwei Seiten, mit der Suche per Wischen nach unten und dem App-Umschalter per Wischen nach oben. Alles ist natives JavaScript; nur der Projektglobus nutzt three.js, und die klassische Website behält GSAP für ihre Animationen.',
    'Hinter „Privater Bereich“ steht ein Dashboard mit PHP-Sitzung auf MySQL: Erinnerungen, ein Kalender, der mit dem Stundenplan des IUT synchronisiert ist, Notizen, die Verfolgung der Suche nach einem dualen Studienplatz und ein Leser für meinen mit GitHub verbundenen Obsidian-Vault.',
    'Zur Sicherheit: Jedes Inline-Skript trägt eine CSP-Nonce, die Header sind streng (CSP, HSTS), das Formular läuft über Cloudflare Turnstile, und kein Geheimnis gelangt in den Browser. Der Code des öffentlichen Teils liegt auf GitHub, ohne die Konfigurationsdateien und ohne den privaten Bereich.',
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
    'Das war mein erster HID-Machbarkeitsnachweis, vor dem T-Dongle S3. Ich habe ihn in einer isolierten Testumgebung für einen Sensibilisierungs-Workshop gebaut.',
    'Ein als HID programmierter Mikrocontroller gibt sich als Tastatur aus und tippt ein Skript, sobald er eingesteckt wird. Er lief nie woanders als auf meinem eigenen Rechner.',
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
