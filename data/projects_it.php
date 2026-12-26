<?php
/* Projets en italien. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, sonda di rilevamento rete e Wi-Fi',
  'summary' => 'Una sonda che individua i dispositivi sconosciuti incrociando la rete cablata e il Wi-Fi a 2,4 GHz, senza installare nulla sui computer.',
  'role' => 'Capoprogetto, gruppo di quattro',
  'story' => [
    'Per proteggere una rete bisogna sapere che cosa è collegato in questo momento. Gli strumenti di inventario classici vedono solo le macchine dichiarate, perché si appoggiano a un piccolo programma installato su ognuna. Un dispositivo pirata non ce l\'ha.',
    'AURA parte da NetAlertX, che vede le macchine che entrano nella rete cablata, e aggiunge ciò che gli manca: l\'ascolto del Wi-Fi con una sonda Kismet su Raspberry Pi, l\'incrocio delle due fonti, la mappa del sito e gli allarmi.',
    'Quattro scenari dimostrativi guidano il progetto: un dispositivo sconosciuto che si collega, un access point Wi-Fi abusivo rintracciato fino alla presa dello switch a cui è collegato, un hotspot che aggira il firewall e uno switch non dichiarato, tradito da più dispositivi dietro la stessa presa.',
    'Guido il gruppo e sviluppo la dashboard di supervisione: un\'API FastAPI, un database SQLite, topologia, cronologia, account e registro degli accessi. Dalla versione 3.1, cinque accessi falliti di seguito aprono un incidente per gli amministratori.',
    'Guidare quattro persone per un anno mi insegna quanto il codice: dividere il lavoro in lotti, tenere un registro delle modifiche, testare prima di unire (oltre 200 test automatici finora) e presentare il lavoro a una commissione.',
  ],
  'links' => [0 => 'Sito del progetto'],
],

'kifaitoo-windows' => [
  'title' => 'Rete Windows su due sedi',
  'summary' => 'Un dominio Active Directory su due edifici, con servizi di rete (DNS, DHCP) raddoppiati in caso di guasto.',
  'period' => 'Semestre 5',
  'role' => 'Progetto SAÉ',
  'story' => [
    'L\'azienda fittizia Kifaitoo occupa due edifici, Barnave e Alpes. Ho dato a ogni reparto la sua sottorete, della dimensione giusta (VLSM), e collegato le due sedi con due router Windows e rotte statiche.',
    'Due controller di dominio Windows Server 2025 gestiscono la directory e il DNS. Il DHCP è bilanciato al 50/50 tra i due server: se uno si ferma, l\'altro si fa carico di tutto il servizio. I siti Active Directory indirizzano ogni postazione al controller del proprio edificio.',
    'I permessi sulle cartelle passano dai gruppi (metodo AGDLP) e ogni utente vede solo le cartelle a cui ha accesso. Due regole inviate dal dominio (GPO) limitano il pannello di controllo e il cestino.',
    'La consegna non chiedeva di rafforzare la sicurezza: il firewall di Windows è disattivato su server e router. In produzione andrebbero aperte solo le porte necessarie (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'I due edifici, i loro reparti e i server che si replicano.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Infrastruttura web virtualizzata',
  'summary' => 'Quattro macchine virtuali Debian su XCP-ng: un gateway, un WordPress, un Nextcloud e un server di backup.',
  'period' => 'Semestre 5',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho installato quattro macchine virtuali Debian sul cloud XCP-ng dell\'IUT. La prima fa da gateway: filtra il traffico e manda ogni visitatore al sito giusto. Le altre tre ospitano un WordPress, un Nextcloud e i backup.',
    'Il gateway collega l\'esterno e la rete interna, con nftables. Ho tolto di proposito l\'accesso diretto a Internet alle altre macchine. Per amministrarle passo prima dal gateway, in SSH con una chiave.',
    'La rete cadeva a ogni riavvio: due strumenti, ifupdown e NetworkManager, si contendevano la configurazione. Da allora ne tengo uno solo per macchina.',
  ],
  'gallery' => [
    'Le risorse in uso, viste in Xen Orchestra.',
    'Una sola macchina è esposta, le altre restano nella rete interna.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: due sedi Windows su Proxmox',
  'summary' => 'Dieci macchine virtuali su un solo Proxmox: una sede e una filiale collegate da un tunnel cifrato, un Active Directory, cartelle condivise e una macchina riservata all\'amministrazione.',
  'period' => 'Semestre 5',
  'role' => 'Lavoro in coppia',
  'story' => [
    'La consegna era costruire il sistema informativo di un\'azienda fittizia, ACME.inc, con una sede centrale e una filiale. Tutto sta su un unico host Proxmox 9.2, dieci macchine virtuali in totale. L\'ho fatto in coppia.',
    'Ogni sede ha il suo firewall pfSense e le sue reti separate (VLAN). Un tunnel cifrato IPsec collega le due e ogni interfaccia ha le proprie regole di filtraggio. I due controller di dominio usano Windows Server Core, quindi senza desktop: li amministriamo in PowerShell da un bastion, una macchina riservata a questo scopo.',
    'Le cartelle condivise vengono copiate tra le due sedi (DFS) e i permessi passano dai gruppi (metodo AGDLP). Li abbiamo verificati con quattro account di prova, da una postazione della sede e una della filiale: ognuno ha esattamente gli accessi previsti. Si aggiungono criteri di gruppo, una password di amministratore diversa per ogni macchina (LAPS), la firma obbligatoria degli scambi di file (SMB), la raccolta dei log di sicurezza, un backup Veeam del file server e una sintesi di sicurezza tratta dalle guide dell\'ANSSI.',
    'Diverse cose si sono inceppate. Windows si era installato sul disco sbagliato, che abbiamo dovuto ingrandire e ridividere con diskpart. La digitazione automatica nella console perdeva le maiuscole con una tastiera AZERTY, quindi abbiamo scritto i comandi a mano. Il bastion non voleva avviarsi finché non abbiamo corretto l\'impostazione del processore della VM.',
    'Situazione all\'11 dicembre, giorno della dimostrazione: i due controller si sincronizzano e le cartelle condivise sono raggiungibili da entrambi i lati del tunnel. Restano aperti tre punti: la seconda radice DFS (un flusso è bloccato tra le sedi), gli strumenti di amministrazione del bastion, che richiedono un accesso a Internet, e gli snapshot delle VM. Ho scritto un piano di test macchina per macchina, con il risultato atteso di ogni comando. Ci ha fatto da traccia per la dimostrazione.',
  ],
  'gallery' => [
    'Prova di accesso alla cartella condivisa, con un account fittizio.',
    'La sede e la filiale, collegate da un tunnel IPsec.',
  ],
],

'durcissement-linux' => [
  'title' => 'Hardening di server Debian',
  'summary' => 'Quattro esercitazioni per mettere in sicurezza dei server Debian: avvio protetto, disco cifrato, SSH, firewall, certificati e permessi di Apache ridotti.',
  'period' => 'Semestre 5',
  'role' => 'Laboratori',
  'story' => [
    'Quattro sessioni con lo stesso principio: partire da server Debian installati con le impostazioni predefinite e chiudere le porte una per una. Tutto gira in VirtualBox, con un reverse proxy, un server web, un server di backup e un bastion.',
    'Prima l\'avvio e il disco: una password su GRUB, volumi LVM, poi /var spostato su un volume cifrato con LUKS. Poi gli account: password più severe, diritti di amministratore limitati (sudo), trasferimenti di file chiusi in una sola cartella (SFTP), limiti di risorse e un codice usa e getta (TOTP) per collegarsi in SSH.',
    'Sul lato rete, il firewall nftables ignora senza rispondere ciò che arriva dall\'esterno. Le porte SSH restano chiuse e si aprono solo dopo una serie di connessioni nell\'ordine giusto: è il port knocking. Ho poi ritrovato quella serie in una cattura del traffico, perché viaggia in chiaro. Il port knocking nasconde il servizio ma non controlla chi si collega, quindi dietro la chiave SSH resta obbligatoria.',
    'L\'ultima sessione raccoglie i log su un server con rsyslog, crea un\'autorità di certificazione a due livelli con OpenSSL, in grado di annullare un certificato, e limita ciò che Apache può fare con AppArmor. Il profilo Apache previsto dalla consegna non esisteva sulla mia Debian. L\'ho scritto a mano.',
    'L\'autenticazione SSH basata sull\'host mi ha bloccato su tre dettagli: permessi dei file, un file mancante su una delle destinazioni e l\'indirizzo IP da dichiarare oltre al nome quando la risoluzione DNS è disattivata. Ho annotato ogni trappola in una scheda, con il comando che la risolve.',
  ],
  'gallery' => [
    'Il proxy e il bastion filtrano tutto ciò che arriva dall\'esterno.',
    'Il log di knockd: la sequenza giusta di porte apre SSH, un\'altra lo richiude.',
    'Con la chiave la connessione passa. Senza, viene rifiutata.',
    'AppArmor attivo: da Apache, uno script non può più scrivere né eseguire comandi.',
    'Il server web risponde in TLS 1.3, con un certificato firmato dall\'autorità del laboratorio.',
  ],
],

'supervision-nagios' => [
  'title' => 'Monitoraggio con Nagios e Centreon',
  'summary' => 'Macchine Linux e Windows controllate da Nagios, poi uno switch Cisco controllato da Centreon, con un avviso in caso di password errata.',
  'period' => 'Semestre 5',
  'role' => 'Laboratori',
  'story' => [
    'Primo laboratorio: un Nagios Core su Debian 13 deve sorvegliare un client Linux, un client Windows, il gateway, il DNS e il DHCP dell\'aula. Il modello di host fornito era incompleto. Gli host restavano grigi finché non ho aggiunto il comando di controllo.',
    'Il DNS e il DHCP sono testati tramite il loro servizio, non con un ping. Il comando check_dns non esisteva, quindi l\'ho dichiarato. Il client Windows bloccava il ping: il suo stato passa dall\'agente NCPA, che riporta anche CPU, memoria e disco. Alla fine, Nagios segue 8 host e 15 servizi, con una mappa della rete.',
    'Seconda esercitazione: Centreon e uno switch Cisco 2960, interrogato in SNMP v2c, con un controllo per porta. Ho aggiunto anche l\'inverso: quando qualcuno interroga lo switch con una password SNMP sbagliata (la «community»), è lo switch stesso ad avvisare, il servizio passa in critico e il log riporta l\'indirizzo del mittente.',
    'Due guasti mi hanno preso tempo. La macchina Centreon non otteneva più un indirizzo una volta collegata dietro lo switch: le ho dato un IP fisso. I controlli non partivano più dopo uno scarto di un\'ora dell\'orologio: è stato necessario riavviare i servizi.',
    'In Wireshark quella password SNMP v2c si legge in chiaro. In produzione serve SNMPv3, che verifica l\'identità e cifra, con un elenco di indirizzi autorizzati. La dashboard e le notifiche via mail erano facoltative e non le ho fatte.',
  ],
  'gallery' => [
    'Nagios: stato delle macchine. Il client Windows non risponde.',
    'La mappa delle macchine monitorate.',
    'Centreon: un tentativo di connessione SNMP sospetto genera un allarme critico.',
    'L\'agente NCPA su Windows: disco, memoria e processore.',
  ],
],

'audit-ipbx' => [
  'title' => 'Audit di sicurezza di un centralino IP con SIPVicious',
  'summary' => 'Ricerca del server, degli interni e delle password su un centralino FreePBX di laboratorio, poi correzione e nuovo test. Tutto su una rete isolata.',
  'period' => 'Semestre 5',
  'role' => 'In coppia',
  'story' => [
    'Il laboratorio ci mette nei panni degli auditor: un\'azienda fittizia fa testare il suo FreePBX 17. Tutto avviene in un ambiente di laboratorio isolato, senza uscita verso Internet, con una macchina attaccante e una macchina bersaglio. Avevamo montato quel FreePBX nel laboratorio precedente: interni, segreteria, risponditore automatico e cifratura SRTP.',
    'La ricognizione trova il server in pochi secondi, versione compresa, perché è lui stesso ad annunciarla nelle risposte (intestazione User-Agent). La ricerca degli interni non dà nulla: Asterisk 22 usa ormai solo PJSIP, che risponde allo stesso modo per un interno esistente e per uno sconosciuto. La consegna puntava al vecchio modulo, chan_sip, quindi abbiamo spiegato per iscritto perché l\'attacco fallisce.',
    'Le password predefinite erano solide e fail2ban era già attivo. Per la dimostrazione abbiamo indebolito di proposito un account di prova. Il suo segreto di quattro cifre cade subito, e una parola del dizionario cade al primo tentativo. Con quell\'account un softphone si registra e chiama un altro interno. Il segreto casuale di 32 caratteri ha resistito alle nostre tre tecniche.',
    'Sul fronte della difesa: password robuste ovunque, chiamate anonime disattivate, fail2ban riattivato. Una sorpresa lungo la strada: fermare una regola di fail2ban la elimina, e abbiamo dovuto riavviare tutto il servizio per ritrovarla. Al nuovo test, il nostro indirizzo viene bloccato al primo tentativo.',
    'Cambiare la porta SIP non protegge quasi nulla: una scansione su più porte richiede qualche secondo in più. Non abbiamo lanciato svcrash, che prende di mira lo scanner di un terzo. Senza mandato, ricade nell\'articolo 323-1 del codice penale francese.',
  ],
  'gallery' => [
    'svmap riconosce il server FreePBX, svwar non trova nessun interno.',
    'fail2ban: 1592 tentativi falliti, un indirizzo bloccato.',
    'I tre interni di prova creati in FreePBX.',
    'Un telefono SIP in chiamata durante le prove.',
  ],
],

'openstack-scripte' => [
  'title' => 'Infrastruttura OpenStack distribuita con script',
  'summary' => 'Script Bash che creano ed eliminano, per un cliente, due ambienti di tre macchine virtuali che si configurano da sole all\'avvio.',
  'period' => 'Semestre 5',
  'role' => 'Lavoro in coppia',
  'story' => [
    'La consegna: distribuire sull\'OpenStack dell\'IUT l\'infrastruttura di un cliente con un solo comando, e poterla eliminare in modo altrettanto pulito. Ci sono due ambienti indipendenti, test e prod. Ognuno ha un proxy, un server web e un database su Debian 13.',
    'Ogni ambiente ha la sua rete privata e il suo router. Gli accessi sono ridotti al minimo: solo il proxy è raggiungibile dall\'esterno, il server web accetta solo il proxy e il database accetta solo il server web. Al primo avvio, cloud-init installa i programmi e crea tre utenti, i cui diritti di amministrazione cambiano secondo la macchina e l\'ambiente.',
    'La mia parte: il controllo dei dati inseriti e della configurazione, i nomi delle risorse, la rete, le regole di accesso, i modelli cloud-init e la sequenza dei due script. Ho gestito anche il repository e le fusioni.',
    'Lo script si rifiuta di partire se mancano le chiavi SSH o se l\'ambiente esiste già. L\'eliminazione si può rilanciare senza errori. Abbiamo rifatto tutto da una copia nuova del repository. Abbiamo usato Claude per scrivere e rileggere una parte del codice, e il README lo dice.',
    'I servizi sono installati, non configurati: PostgreSQL ascolta solo su localhost e nginx mostra la sua pagina predefinita. È scritto nei limiti del README. Nello stesso modulo ho distribuito una macchina Azure in tre modi: dal portale, da riga di comando e con un modello Bicep.',
  ],
  'gallery' => [
    'Lo script rifiuta i dati sbagliati e spiega perché.',
    'Due ambienti identici, distribuiti dallo stesso script.',
  ],
],

'wifi-avance' => [
  'title' => 'Misure di throughput Wi-Fi su due access point',
  'summary' => 'Distanza, parete divisoria, larghezza di canale e client simultanei misurati su un Cisco Aironet 1142 e poi su un UniFi AC Pro.',
  'period' => 'Semestre 5',
  'role' => 'In coppia',
  'story' => [
    'Tre sessioni per misurare che cosa fa variare la velocità di una rete Wi-Fi. Prima un Cisco Aironet 1142 autonomo, configurato da riga di comando attraverso la porta console. Poi un Ubiquiti UniFi AC Pro, gestito da un controller installato sul mio ThinkPad.',
    'Il metodo non cambia: un trasferimento di 30 secondi con iperf e, in ogni punto, la forza del segnale, il rumore intorno e l\'impostazione radio scelta dai dispositivi. A 1 m a 5 GHz, la Cisco dà circa 70 Mb/s su 144 Mb/s annunciati. La velocità reale si aggira intorno alla metà di quella mostrata.',
    'Una parete in cartongesso fa perdere da 9 a 12 dB di segnale. Due dispositivi che trasmettono insieme si dividono la velocità, non la sommano. Raddoppiare la larghezza del canale, da 20 a 40 MHz, raddoppia la velocità annunciata, ma in pratica abbiamo guadagnato solo il 28 %.',
    'Sulla UniFi non c\'è nessun comando da scrivere: il controller riconosce l\'access point e gli invia la configurazione. Il nostro dispositivo di prova annunciava fino a 866 Mb/s con un canale da 80 MHz e non abbiamo mai misurato più di 35 Mb/s. Il limite era altrove, non nel collegamento radio. Non lo abbiamo individuato.',
    'Nella relazione elenchiamo i difetti delle nostre misure: un server diverso da una sessione all\'altra, una sola misura per punto e un rilievo delle reti vicine fatto troppo tardi, quando 31 reti occupavano l\'aula. Se rifacessi il laboratorio, comincerei da quel rilievo per scegliere un canale libero.',
  ],
  'gallery' => [
    'L\'access point UniFi, uno dei due misurati.',
    'Velocità e segnale in base alla distanza dall\'access point.',
    'La velocità del PC crolla quando l\'iPhone trasmette nello stesso momento.',
    'Velocità negoziata e misurata, da 802.11b a 802.11n.',
  ],
],

'pbx-yeastar' => [
  'title' => 'Centralino Yeastar collegato a un trunk SIP',
  'summary' => 'Un centralino telefonico Yeastar montato in laboratorio e collegato a un operatore (trunk SIP), con chiamate verificate nei due sensi.',
  'period' => 'Novembre 2026',
  'role' => 'Alternanza presso AMGCOM',
  'story' => [
    'AMGCOM, dove svolgo l\'apprendistato, installa telefonia e accessi a Internet. L\'azienda propone già un centralino (PBX) e vuole sapere se Yeastar può completare la sua offerta. Il mio compito è montare un centralino di prova e arrivare fino alle chiamate reali.',
    'Ho installato Yeastar P-Series Software Edition in una macchina virtuale VMware. Il centralino arriva con un indirizzo fisso che non corrispondeva alla rete dell\'ufficio. Ho adattato la rete virtuale di VMware a quell\'indirizzo invece di toccare la rete dell\'azienda.',
    'Attivata la licenza di prova, ho creato i numeri interni e collegato un telefono software (softphone), per provare senza toccare i telefoni in servizio. La linea dell\'operatore non si collegava: al primo salvataggio, il campo del server aveva conservato un vecchio valore. Bisogna anche dichiarare all\'operatore l\'indirizzo pubblico della sede. Altrimenti la linea si collega, ma le chiamate in uscita non passano.',
    'Le chiamate in entrata e in uscita funzionano. Resta da verificare l\'audio su una chiamata lunga, provare il risponditore automatico, la coda di attesa e la segreteria, poi scrivere il confronto con la soluzione attuale. Questo lavoro è la base della mia tesi di apprendistato.',
  ],
  'gallery' => [
    'La procedura guidata di installazione, subito dopo l\'attivazione della licenza.',
    'Una chiamata in arrivo sul telefono software. I numeri sono sfocati.',
    'Il percorso di una chiamata, dal softphone alla rete telefonica.',
    'I cinque interni creati nello Yeastar.',
    'MicroSIP, registrato sull\'interno 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Mettere in sicurezza un sistema informativo',
  'summary' => 'Due firewall che si danno il cambio, cinque zone separate, un filtro web, certificati e una sorveglianza centrale per proteggere un negozio online.',
  'period' => 'Semestre 4',
  'role' => 'Gruppo di tre',
  'story' => [
    'In un gruppo di tre, abbiamo creato otto macchine virtuali per rafforzare l\'infrastruttura web di un rivenditore di pneumatici.',
    'Due firewall OPNsense si danno il cambio: se cade il primo, subentra il secondo. La rete è divisa in cinque zone separate (DMZ). Davanti ai server web, un filtro ModSecurity blocca gli attacchi più comuni con le regole OWASP. I client sono identificati da certificati e l\'Active Directory risponde solo su connessione cifrata (LDAPS). Tutta l\'amministrazione passa da un bastion con doppia autenticazione.',
    'Ho riunito la sorveglianza in Wazuh. Incrocia i log dei firewall, del filtro web e del server di file (SFTP) e segnala ogni modifica ai file controllati.',
    'Ho imparato a prevedere più livelli di difesa prima di scegliere gli strumenti.',
  ],
  'gallery' => [
    'Le regole del firewall per la zona di autenticazione.',
    'Cinque macchine controllate da Wazuh.',
    'Cinque DMZ separate, dietro due firewall ridondanti.',
    'I flussi autorizzati e l\'invio dei log a Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Rete sicura multisede',
  'summary' => 'Una sede e dei negozi collegati da una VPN cifrata, accesso remoto con doppia autenticazione e navigazione filtrata.',
  'period' => 'Semestre 3',
  'role' => 'Progetto di gruppo',
  'story' => [
    'In gruppo, abbiamo collegato una sede centrale ai suoi negozi in VPN, per una catena che prevede di aprirne 90.',
    'La sede ha un firewall OPNsense, i negozi un pfSense, e li collegano tunnel IPsec cifrati in AES-256. I dipendenti in trasferta si connettono con OpenVPN e doppia autenticazione. La navigazione passa da un filtro, il proxy Squid.',
    'I tunnel non volevano stabilirsi tra OPNsense e pfSense. Leggendo i log abbiamo visto che i due firewall non si presentavano allo stesso modo. Abbiamo risolto imponendo a ciascuno il proprio indirizzo IP come identificativo.',
    'Da allora, quando una VPN non funziona, comincio dai suoi log.',
  ],
  'gallery' => [
    'L\'impostazione della cifratura del tunnel in pfSense.',
    'La correzione in OPNsense: l\'indirizzo IP fa da identificativo.',
    'Un file di prova antivirus, bloccato dal filtro Squid.',
    'La sede, i due negozi e l\'accesso remoto.',
  ],
],

'retro-rf' => [
  'title' => 'Reverse engineering di un telecomando RF',
  'summary' => 'Catturare, capire e ritrasmettere il segnale di un telecomando a 433 MHz con una radio controllata dal computer.',
  'period' => 'Semestre 3',
  'role' => 'Progetto in coppia',
  'story' => [
    'In coppia, con due radio controllate dal computer (ADALM-Pluto), ho catturato il segnale di un telecomando a 433 MHz per capirlo e poi ritrasmetterlo.',
    'Abbiamo tradotto il segnale in bit con Universal Radio Hacker per ritrovarne la struttura: un segnale di inizio, l\'indirizzo del telecomando, poi il comando. In seguito lo abbiamo ritrasmesso da GNU Radio.',
    'La trasmissione ha funzionato solo rispettando il formato del componente, il protocollo EV1527: il LED del ricevitore si è acceso. Il codice di questo telecomando non cambia mai, quindi una volta captato si può ripetere a volontà.',
  ],
  'gallery' => [
    'Il segnale del telecomando, a 433,92 MHz.',
    'Il frame del pulsante D, demodulato in URH.',
    'La catena di decodifica, in GNU Radio.',
    'La scheda ricevente con i suoi quattro relè.',
  ],
],

'boite-lettres' => [
  'title' => 'Cassetta postale connessa',
  'summary' => 'Una cassetta postale con sensori Arduino, un server Java e un\'applicazione che si scambiano messaggi in un formato fatto in casa.',
  'period' => 'Semestre 3',
  'role' => 'Progetto di gruppo',
  'story' => [
    'Ho progettato una cassetta postale che avvisa appena arriva la posta.',
    'Una scheda Arduino Mega legge i sensori di apertura e di presenza della posta e comanda una serratura motorizzata. Invia i messaggi via cavo a un server Java, che li registra e tiene aggiornato lo stato. Un\'applicazione Java mostra tutto in diretta e comanda la serratura a distanza.',
    'Gran parte del lavoro riguardava il linguaggio comune ai tre programmi: il formato dei messaggi, la gestione degli errori e gli schemi UML. Ho imparato a fissare le regole di uno scambio prima di scrivere il codice.',
  ],
  'stack' => [4 => 'Collegamento seriale'],
  'gallery' => [
    'Lo schermo della cassetta quando è vuota.',
    'La console del server durante la dimostrazione: l\'ordine di apertura arriva dal telefono.',
    'L\'architettura: la cassetta, il server e l\'app.',
    'Lo sblocco a distanza, messaggio per messaggio.',
    'Il mockup dell\'app Android.',
    'Il formato dei messaggi scambiati.',
  ],
],

'pentest' => [
  'title' => 'Metodologia del penetration test',
  'summary' => 'Ricognizione, inventario dei servizi e prove di password, su una rete isolata.',
  'period' => 'Semestre 3',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho scoperto i test di intrusione (pentest) con Kali Linux, in un ambiente di prova isolato.',
    'Tutto ruotava intorno al metodo: definire il bersaglio, esplorarlo, elencare i servizi visibili, poi provare a entrare tentando una password dopo l\'altra.',
    'L\'ho svolto in parallelo ai progetti di difesa e ho ritrovato le tracce dei miei attacchi negli avvisi dello strumento di sorveglianza (SIEM). Aver condotto l\'attacco io stesso mi aiuta quando passo alla difesa.',
  ],
  'stack' => [1 => 'Ricognizione'],
  'gallery' => [
    'Le tappe seguite, dalla definizione alla rilettura degli allarmi.',
  ],
],

'playlists' => [
  'title' => 'Gestore di playlist',
  'summary' => 'Una piccola applicazione web in Python e MySQL che ordina i brani per genere e genera playlist.',
  'period' => 'Semestre 2',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho sviluppato un\'applicazione web in Python per gestire un catalogo di brani e generare playlist per genere. I dati sono in un database MySQL.',
    'Prima ho disegnato le tabelle del database e i loro collegamenti, poi ho scritto uno script che crea il database e importa il catalogo da un file CSV. Su una macchina nuova basta un solo comando.',
    'Ne conservo due riflessi: separare l\'accesso ai dati dall\'interfaccia e scrivere una documentazione di installazione abbastanza chiara perché qualcun altro possa ricostruire tutto senza di me.',
  ],
  'gallery' => [
    'La pagina delle statistiche: 100 brani, suddivisi per genere.',
    'Le quattro tabelle del database e i loro legami.',
  ],
],

'wifi-campus' => [
  'title' => 'Studio del Wi-Fi del campus',
  'summary' => 'Misure del segnale, calcoli e mappa della copertura Wi-Fi dell\'IUT.',
  'period' => 'Semestre 1',
  'role' => 'Progetto di gruppo',
  'story' => [
    'Ho misurato collegamenti reali, sia radio sia cablati.',
    'Sul lato radio, ho trovato tre access point nascosti e misurato la forza del segnale (in dBm) dietro vari ostacoli. Poi ho simulato la copertura in UniFi Design Center, a partire dalle planimetrie degli edifici.',
    'Le mie misure corrispondevano al calcolo teorico a 5 GHz, tranne in un\'aula dove le interferenze falsavano il modello. Ne ricavo che una simulazione va verificata sul campo. Sul lato cablato, ho letto un collegamento RS232 bit per bit con l\'oscilloscopio.',
  ],
  'stack' => [2 => 'Bilancio di collegamento'],
  'gallery' => [
    'La copertura di un access point nell\'aula C008.',
    'Lo stesso studio nell\'aula A003.',
  ],
],

'infra-entreprise' => [
  'title' => 'Infrastruttura di rete aziendale',
  'summary' => 'Una rete aziendale divisa per reparto, con la procedura per rimetterla in piedi dopo un guasto.',
  'period' => 'Semestre 1',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho costruito in Cisco Packet Tracer la rete completa di una PMI fittizia di dieci postazioni.',
    'Ha quattro reti separate (VLAN), una per reparto, ognuna con un intervallo di indirizzi su misura. Un instradamento 802.1Q porta il traffico da un reparto all\'altro, e le prese delle postazioni si attivano senza attesa (PortFast).',
    'Ho consegnato anche un documento di ripristino dopo un guasto: una procedura passo per passo, comandi compresi. Quel tipo di documento mi è stato richiesto in quasi tutti i progetti successivi.',
  ],
  'stack' => [4 => 'Indirizzamento IP'],
  'gallery' => [
    'Quattro VLAN, una per reparto.',
    'Il piano di cablaggio: amministrazione, marketing e servizio clienti.',
    'Le sale dello sviluppo.',
  ],
],

'sites-clients' => [
  'title' => 'Siti vetrina per clienti',
  'summary' => 'Siti progettati e mantenuti per clienti, tra cui quello di RS Event\'s, azienda di pirotecnica ed eventi.',
  'period' => 'Dal 2025',
  'role' => 'Progettazione, sviluppo, manutenzione',
  'story' => [
    'Progetto e sviluppo siti vetrina per clienti reali. Il primo online è quello di RS Event\'s, azienda di pirotecnica ed eventi.',
    'Il sito presenta i servizi, la galleria e i contatti, e si adatta sia al telefono sia al computer.',
    'Poi mi occupo della manutenzione quotidiana: contenuti, immagini, posizionamento sui motori di ricerca. Altri siti sono in corso.',
    'Qui è il cliente a validare il risultato, con le sue scadenze e le sue richieste di modifica.',
  ],
  'gallery' => [
    'La pagina dei servizi del sito.',
    'La pagina iniziale sul telefono.',
  ],
],

'homelab' => [
  'title' => 'Homelab: IA locale su un Dell Optiplex',
  'summary' => 'Un Dell Optiplex con Debian 13 che fa girare modelli linguistici, Wikipedia offline e i miei strumenti di laboratorio. È raggiungibile solo tramite Tailscale.',
  'period' => 'Da dicembre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'Il punto di partenza è un Dell Optiplex 7040: un Core i5-6500, 8 GB di RAM su un solo modulo, un SSD da 256 GB e nessuna scheda grafica. Volevo sapere quale IA locale può girare su una macchina così.',
    'Il server usa Debian 13. Il firewall rifiuta tutte le connessioni in ingresso, tranne quelle di Tailscale, la mia rete privata, e un accesso SSH di emergenza da casa. Nessun servizio è esposto su Internet.',
    'Ollama carica un solo modello alla volta e lo toglie dalla memoria dopo cinque minuti, altrimenti si riempie in fretta. Ho cronometrato quattro modelli compressi (formato Q4). Un modello da 3 miliardi di parametri scrive da 7,5 a 7,9 token, cioè pezzi di parole, al secondo. Uno da 7 miliardi scende a 3,5. Ci parlo da Open WebUI. Kiwix mi dà Wikipedia in francese offline, un file da 55 GB.',
    'Diverse cose si sono inceppate. I modelli non si scaricavano per via di un tipo di indirizzo di rete (NAT64) che Ollama rifiuta: li ho presi direttamente, controllando che ogni file fosse integro. Senza scheda grafica, un\'immagine generata richiedeva 24 secondi con un risultato insufficiente, quindi ho disinstallato lo strumento. Uno strumento per la ricerca di informazioni pubbliche (OSINT) ha smesso di rispondere quando il suo fornitore di IA remoto ha chiuso. L\'ho ricollegato all\'Ollama locale, con una regola del firewall limitata alla sua rete.',
    'Una dashboard fatta in casa mostra lo stato di ogni servizio e uno storico di memoria, processore e disco. Gli strumenti per i test di intrusione non partono mai da soli: li avvio a mano, sulle mie macchine. Con 8 GB di memoria, ogni servizio in più toglie spazio a un altro. Per questo annoto ogni modifica con il comando che la annulla.',
  ],
  'gallery' => [
    'La mia dashboard: memoria, processore, disco e lo spazio occupato da ogni strumento.',
    'I servizi della macchina e le velocità misurate.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, bot che controlla gli annunci dell\'usato',
  'summary' => 'Un bot che sorveglia Vinted, eBay e Leboncoin, dà a ogni annuncio un voto su 100 e avvisa su Discord, iPhone e mail.',
  'period' => 'Da ottobre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'Cercavo materiale usato senza passare le serate sui siti di annunci. Prima di scrivere una riga, ho provato ogni sito dal vivo. Il vecchio ingresso di Vinted per i programmi (la sua API) non risponde più, e questo rompe la maggior parte dei progetti esistenti. Leboncoin mostra un captcha già alla prima richiesta.',
    'Così ho scritto il mio bot invece di riprenderne uno. Passa dall\'API interna di Vinted e dall\'API ufficiale di eBay. Per Leboncoin non aggiro nulla: il bot legge nella mia casella di posta gli avvisi ufficiali del sito.',
    'I progetti esistenti reagiscono a parole chiave. Io volevo un parere sul prezzo. Il bot confronta l\'annuncio con il prezzo mediano dello stesso modello, calcolato sugli annunci già visti. Se costa oltre il 60 % in meno, il voto scende: un annuncio troppo bello è più spesso una truffa che un affare. Contano anche il voto del venditore, la descrizione, le foto e l\'età dell\'annuncio.',
    'Il bot gira senza sosta sul mio VPS, un server a noleggio. Mi avvisa su tre canali secondo il voto: Discord da 55, una notifica sull\'iPhone da 70, una mail da 85. Avvisa, non compra nulla.',
    'I limiti sono scritti nel README. L\'API di Vinted può cambiare senza preavviso, quindi il bot annota l\'errore invece di fare come se non ci fossero annunci. Basta un errore di battitura per ingannare gli elenchi di parole chiave: durante i test, un annuncio di materiale bloccato è passato per una lettera di troppo.',
  ],
  'gallery' => [
    'Il voto dato dal bot a tre annunci di esempio, con i motivi.',
    'Il percorso di un annuncio, dalla fonte all\'avviso.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: pubblicità rimossa e schermata iniziale modificata',
  'summary' => 'Una TV Android 11 liberata dalla pubblicità, senza sbloccarla, con una schermata iniziale open source che ho completato in Java.',
  'period' => 'Dicembre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'La TV di famiglia, una Continental Edison 4K con Android 11, mostrava pubblicità e consigli già nella schermata iniziale. I miei vincoli: non sbloccarla (niente root), non sostituire il sistema, poter annullare tutto e non rompere nulla di ciò che usa la famiglia.',
    'Sono partito da CleanYourTV, un progetto open source (licenza MIT) che controlla la TV via Wi-Fi con ADB, lo strumento di diagnosi di Android. Il codice di base non è mio. Le applicazioni fastidiose vengono disattivate, mai disinstallate: otto in tutto, con un backup prima della prima modifica e uno script per tornare indietro.',
    'Un incidente mi ha fermato. La TV ricadeva su una schermata iniziale di emergenza e lo script annullava tutto. La causa: il Wi-Fi era stato salvato proprio dall\'applicazione che volevo disattivare. Spegnerla avrebbe tolto il Wi-Fi, e quindi il mio accesso alla TV. Ho fatto dimenticare la rete alla TV e l\'ho reinserita, così non dipendeva più da quell\'applicazione. Dopo una verifica, ho ripreso.',
    'Le mie aggiunte alla schermata iniziale, in Java: una galleria di sfondi con anteprima, un colore del testo che si adatta alla luminosità dello sfondo e un lettore di video in loop. L\'applicazione non chiede alcun accesso alla rete e pesa meno di 640 KB. Per la condivisione dello schermo da Windows, ho letto il codice pubblicato e i permessi di ogni candidata, poi ho scartato quelle non ancora collaudate.',
    'Alla fine l\'accesso di diagnosi è disattivato e uno script controlla che il suo ingresso (la porta 5555) sia chiuso. Lasciato aperto sulla rete, avrebbe vanificato tutto il resto.',
  ],
  'gallery' => [
    'Prima: la schermata iniziale di Google TV e i contenuti in evidenza.',
    'Prima: file di consigli sotto la schermata iniziale.',
    'Dopo: solo l\'ora, le impostazioni e le app.',
    'La galleria di sfondi che ho aggiunto, con anteprima.',
    'Il video in loop, a schermo intero.',
  ],
],

'iptv-recyclage' => [
  'title' => 'Audit di un decoder IPTV fuori servizio',
  'summary' => 'Un box Android di mia proprietà, provato sulla mia rete e poi smontato: una condivisione di file aperta a tutti e Linux in attesa di un adattatore.',
  'period' => 'Da ottobre 2026',
  'role' => 'Progetto personale, hardware di mia proprietà',
  'story' => [
    'In casa c\'era un decoder IPTV con l\'abbonamento scaduto. Si avvia e si collega al Wi-Fi, ma la sua applicazione non raggiunge più il portale. È hardware mio, provato sulla mia rete. Ne ho fatto un esercizio.',
    'Una scansione completa della rete (nmap) mostra solo due porte aperte, quelle della condivisione di file. Dietro, un Samba del 2011 (3.5.11), limitato a una vecchia versione del protocollo (SMBv1), senza firma e con accesso ospite. Ho creato una cartella nella memoria senza dare alcuna password. Quindi qualsiasi dispositivo della rete locale può leggerci e scriverci.',
    'Ho provato a installare un\'applicazione depositandola in quella condivisione. Il file arriva, ma il sistema del box non offre alcun modo per installarlo: né accesso di diagnosi, né opzioni sviluppatore. Così ho aperto il box. Il processore è un HiSilicon Hi3798M V100, con 4 GB di memoria interna.',
    'Installarci Linux è possibile sulla carta. Non esiste una versione pronta all\'uso e una protezione all\'avvio può bloccare tutto. Per saperlo bisogna leggere i messaggi che il box invia sulla porta seriale mentre si avvia: aspetto l\'adattatore USB che lo permette. Nel frattempo ho scritto l\'elenco di ciò che il produttore avrebbe dovuto correggere sulla condivisione.',
  ],
  'gallery' => [
    'Cosa ha trovato l\'analisi e i prossimi passi.',
  ],
],

'ccna-trainer' => [
  'title' => 'CCNA1 Trainer, il mio strumento di ripasso per il CCNA 1',
  'summary' => 'Un gioco di ripasso generato dai miei appunti: 539 quiz a risposta multipla, un terminale Cisco simulato ed esercizi sulle sottoreti, senza installare nulla.',
  'period' => 'Settembre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'Dovevo ripassare il CCNA 1 per settembre e avevo gli appunti del corso nel mio vault Obsidian. Rileggere non mi bastava, mi servivano domande.',
    'Ho costruito un gioco di allenamento a partire da quegli appunti: 539 domande a scelta multipla, i sei checkpoint, un esame di prova, schede, esercizi pratici, un terminale Cisco simulato, calcoli di sottoreti e IPv6 e tre minigiochi in 3D. Delle flashcard (metodo Leitner) ripropongono le nozioni a intervalli.',
    'Tutto sta in un unico file HTML che si apre nel browser, senza installare nulla. È sincronizzato con il vault, quindi è presente sulle mie due macchine. I progressi invece vivono nel browser e non seguono il file. Ho aggiunto un\'esportazione e un\'importazione in JSON per trasportarli.',
    'Resta un limite: rigenerare il gioco dopo una modifica degli appunti richiede Python e una cartella di lavoro a parte. Il file finale funziona da solo.',
  ],
  'gallery' => [
    'Il terminale Cisco simulato e i suoi obiettivi.',
    'Un minigioco 3D: suddividere un blocco di indirizzi.',
  ],
],

't-dongle-s3' => [
  'title' => 'LilyGO T-Dongle S3: demo BadUSB',
  'summary' => 'Una chiavetta USB programmabile per mostrare il pericolo delle finte chiavette (BadUSB), comandata da una pagina web.',
  'period' => 'Da novembre 2026',
  'role' => 'Progetto personale, uso didattico',
  'story' => [
    'Il T-Dongle S3 di LilyGO è una chiavetta USB costruita attorno a un chip ESP32-S3, con un piccolo schermo, un LED e un lettore microSD. Può farsi passare per una tastiera agli occhi del computer: è il principio di un BadUSB.',
    'Lo uso per dimostrazioni di sensibilizzazione con FleaByte, un software libero. Si comanda da una pagina web, senza Internet, con script di digitazione (DuckyScript) e una tastiera impostata in AZERTY. Lo script dimostrativo apre il blocco note e ci scrive un messaggio, niente di distruttivo.',
    'Ogni test si svolge sulla mia macchina o con un\'autorizzazione scritta (Codice penale francese, articoli 323-1 e seguenti).',
    'Bastano pochi secondi davanti a un computer sbloccato. È quello che mostra la dimostrazione, ed è per questo che si blocca la sessione appena ci si allontana.',
  ],
  'gallery' => [
    'La dimostrazione: bloccare la sessione basta a fermarla.',
  ],
],

'modding-consoles' => [
  'title' => 'Modding di PS Vita e PS4',
  'summary' => 'Dopo la Switch Lite, altre due console sul banco di lavoro.',
  'period' => 'In corso',
  'role' => 'Progetto personale',
  'story' => [
    'Dopo il modchip della Switch Lite, sto lavorando su una PS Vita e una PS4.',
    'Sulla PS4 mi appoggio a GoldHEN, uno strumento open source che permette di avviare applicazioni fatte in casa. Il suo repository è linkato più sotto. Il lavoro è in corso: descriverò qui il materiale e il metodo quando avrò finito.',
  ],
  'gallery' => [
    'A che punto è ogni console.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip su Switch Lite',
  'summary' => 'Un chip RP2040 saldato a mano in una Switch Lite, una copia della memoria e un secondo sistema, separato, per le prove.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho installato un chip di modifica (un modchip) in una Switch Lite, interamente a mano.',
    'La scheda PicoFly è costruita attorno a un chip RP2040. Si collega al processore con fili da 0,1 mm, sottili come un capello. I punti da saldare misurano meno di un millimetro e basta una sola saldatura sbagliata perché la console non si avvii più.',
    'Ho comprato la scheda PicoFly RP2040 su AliExpress.',
    'Con il chip in funzione, ho fatto una copia completa della memoria della console e salvato le sue chiavi. Poi ho installato su una scheda SD un secondo sistema, separato dal primo (una emuMMC, con Atmosphère). Il sistema originale resta intatto e tutte le mie prove si fanno sull\'altro.',
    'Ho imparato a saldare al microscopio pezzi minuscoli. Mi tengo anche una regola: quello che faccio sul sistema modificato non deve mai toccare il sistema originale.',
  ],
  'stack' => [2 => 'Microsaldatura'],
  'gallery' => [
    'Una Switch aperta, per vedere dove sono i pezzi (non è la mia console). Foto: PantheraLeo1359531 e Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'Il chip RP2040 da vicino. Foto: Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'Le prove si fanno su una copia, il sistema originale resta intatto.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak di un iPhone 7',
  'summary' => 'Il jailbreak di un iPhone 7 con Dopamine, senza toccare il suo sistema, e ciò che ha sostituito Cydia.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho fatto il jailbreak di un vecchio iPhone 7, cioè ho tolto i limiti imposti da Apple, con Dopamine, uno strumento open source pubblicato da opa334.',
    'Dopamine non modifica il sistema dell\'iPhone: installa i suoi file a parte (si parla di jailbreak rootless). Dopo ogni riavvio bisogna rilanciarlo dalla sua applicazione. Supporta l\'iPhone 7 (chip A10) con iOS 15, l\'ultima versione principale ricevuta da questo telefono.',
    'Per anni Cydia, l\'applicazione di Jay Freeman (saurik), è stata il negozio delle modifiche per iPhone, i tweak. I jailbreak rootless usano Sileo o Zebra, che li installano da cataloghi online.',
    'Ho visto come si protegge iOS: ogni applicazione è chiusa nel suo spazio, il codice deve essere firmato e la parte di sistema è sigillata. Per questo un jailbreak recente evita di scriverci.',
  ],
  'stack' => [3 => 'Jailbreak rootless'],
  'links' => [1 => 'Sito ufficiale di Dopamine', 2 => 'Cydia, di saurik'],
  'gallery' => [
    'Un jailbreak rootless lascia il sistema intatto.',
  ],
],

'jellyfin' => [
  'title' => 'Server Jellyfin',
  'summary' => 'Un vecchio PC trasformato in server di film e serie per la famiglia, raggiungibile a distanza con una connessione cifrata.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho riciclato un vecchio PC come media server di casa, soprattutto per smettere di pagare abbonamenti.',
    'Jellyfin gira su Linux. Davanti, Nginx riceve le connessioni dall\'esterno e le cifra in HTTPS. Il PC converte i video al volo, con l\'accelerazione hardware, per adattarli alla connessione. In famiglia ognuno ha il suo account.',
    'Ho imparato a rendere accessibile dall\'esterno un servizio ospitato in casa, mettendogli davanti un server intermedio (un reverse proxy).',
  ],
  'gallery' => [
    'Il server, in casa e da fuori.',
  ],
],

'nvr' => [
  'title' => 'Videoregistratore domestico',
  'summary' => 'Un registratore installato in casa per le mie telecamere TAPO, consultabile a distanza via VPN.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho trasformato un altro vecchio PC in videoregistratore per le mie telecamere.',
    'Le telecamere TP-Link TAPO inviano le immagini a un PC con Linux Mint (flusso RTSP). Degli script Bash registrano di continuo e sostituiscono i file più vecchi per non riempire il disco. Tutto resta in casa, mai in un cloud.',
    'Consulto le telecamere via VPN, senza aprire porte sul mio router, e mantengo il controllo di tutto l\'insieme.',
  ],
  'gallery' => [
    'La registrazione e la consultazione via VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Rimessa a nuovo di un ThinkPad T480s',
  'summary' => 'Un portatile usato rimesso a nuovo, con Linux o Windows a scelta all\'accensione.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho comprato un ThinkPad T480s usato e l\'ho ricostruito da solo.',
    'L\'ho smontato del tutto, portato la memoria a 16 GB, montato un SSD da 512 GB e sostituito la batteria interna. Poi ho installato Linux Mint e Windows 11 fianco a fianco: scelgo all\'avvio.',
    'È la macchina che uso ogni giorno. Da allora scelgo e sostituisco da solo i componenti.',
  ],
  'gallery' => [
    'I pezzi cambiati e i due sistemi installati.',
  ],
],

'ce-site' => [
  'title' => 'La creazione di questo sito',
  'summary' => 'Un portfolio in PHP in sei lingue, con una scrivania in stile macOS, una schermata iniziale in stile iOS e la mia area privata.',
  'period' => 'Dal 2025',
  'role' => 'Progetto personale',
  'story' => [
    'Ho scritto questo sito in PHP, senza framework, cioè senza una base già pronta: i file vanno così come sono su IONOS, il mio hosting. Esiste in sei lingue, e uno script blocca la pubblicazione finché manca una traduzione.',
    'La home è un desktop in stile macOS: barra dei menu, Dock con ingrandimento, finestre che si trascinano e si riducono con l\'effetto genio. Sul telefono diventa una schermata Home di iOS su due pagine, con la ricerca scorrendo verso il basso e il selettore di app scorrendo verso l\'alto. È tutto JavaScript nativo; solo il globo dei progetti usa three.js, e il sito classico mantiene GSAP per le sue animazioni.',
    'Dietro «Area privata» c\'è una dashboard protetta da password: promemoria, un calendario sincronizzato con l\'orario dell\'IUT, note, ricerca di apprendistato e un lettore del mio vault Obsidian collegato a GitHub.',
    'Per la sicurezza, il browser esegue solo gli script che ho autorizzato (CSP), la connessione è sempre cifrata (HSTS), un controllo antibot protegge il modulo (Cloudflare Turnstile) e nessun segreto arriva nel browser. Il codice della parte pubblica è su GitHub, senza i file di configurazione né l\'area privata.',
    'Lo uso ogni giorno e continuo a svilupparlo.',
  ],
  'gallery' => [
    'La versione desktop, su computer.',
    'La stessa versione, sul telefono.',
    'L\'app delle schede cyber.',
    'Il sito classico.',
  ],
],

'badusb-arduino' => [
  'title' => 'BadUSB con Arduino',
  'summary' => 'Un Arduino travestito da tastiera, per mostrare il pericolo di una chiavetta USB sconosciuta.',
  'role' => 'Laboratorio di sensibilizzazione',
  'story' => [
    'È stato il mio primo tentativo sull\'argomento, prima del T-Dongle S3. L\'ho montato in un ambiente di prova isolato, per un\'esercitazione di sensibilizzazione.',
    'La scheda si fa passare per una tastiera e scrive da sola un testo preparato appena la si collega. Non è mai stata usata fuori dalla mia macchina.',
    'Volevo mostrare perché non bisogna mai collegare una chiavetta USB trovata. Il lavoro riguardava sia l\'attacco sia il modo di spiegare il rischio.',
  ],
  'stack' => [2 => 'Sensibilizzazione'],
  'gallery' => [
    'Il computer si fida di ciò che si presenta come una tastiera.',
  ],
],

'app-bien-etre' => [
  'title' => 'App di benessere',
  'summary' => 'Un\'app Android no-code che riunisce meditazione, diario e monitoraggio delle abitudini.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho progettato un\'app Android no-code attorno a tre usi: meditazione guidata, un diario e monitoraggio delle abitudini con statistiche.',
    'Ho curato soprattutto l\'interfaccia, in Material Design, e le notifiche quotidiane, perché l\'app faccia venire voglia di tornarci.',
    'Ho messo l\'uso quotidiano davanti al numero di funzioni.',
  ],
  'gallery' => [
    'I tre usi dell\'app.',
  ],
],

];
