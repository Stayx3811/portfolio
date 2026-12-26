<?php
/* Projets en italien. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, sonda di rilevamento rete e Wi-Fi',
  'summary' => 'Una sonda che individua i dispositivi sconosciuti incrociando la rete cablata e il Wi-Fi a 2,4 GHz, senza agenti sulle macchine.',
  'role' => 'Capoprogetto, gruppo di quattro',
  'story' => [
    'Per proteggere una rete bisogna sapere che cosa vi è collegato in questo momento. Gli strumenti di inventario classici vedono solo il parco dichiarato, perché passano da un agente. Un dispositivo pirata non ne ha.',
    'AURA parte da NetAlertX, che vede le macchine che entrano nella rete cablata, e aggiunge ciò che gli manca: l\'ascolto del Wi-Fi con una sonda Kismet su Raspberry Pi, l\'incrocio delle due fonti, la mappa del sito e gli allarmi.',
    'Il progetto ruota attorno a quattro scenari dimostrativi: un dispositivo sconosciuto che si collega, un access point Wi-Fi pirata ricondotto alla sua porta di switch via SNMP, un hotspot del telefono che fa passare traffico fuori dal firewall e uno switch non dichiarato che mostra più indirizzi MAC dietro una sola porta.',
    'Guido il gruppo e sviluppo la dashboard di supervisione: un\'API FastAPI, un database SQLite, topologia, cronologia, account e registro degli accessi. Dalla versione 3.1, cinque accessi falliti di seguito aprono un incidente per gli amministratori.',
    'Guidare quattro persone per un anno mi insegna quanto il codice: dividere il lavoro in lotti, tenere un registro delle modifiche, testare prima di unire (oltre 200 test automatici finora) e presentare il lavoro a una commissione.',
  ],
  'links' => [0 => 'Sito del progetto'],
],

'kifaitoo-windows' => [
  'title' => 'Rete Windows su due sedi',
  'summary' => 'Un dominio Active Directory distribuito su due edifici, con DNS e DHCP ridondanti.',
  'period' => 'Semestre 5',
  'role' => 'Progetto SAÉ',
  'story' => [
    'L\'azienda fittizia Kifaitoo occupa due edifici, Barnave e Alpes. Ho suddiviso l\'indirizzamento con VLSM, una sottorete per reparto, e collegato le due sedi con due router Windows e rotte statiche.',
    'Due controller di dominio Windows Server 2025 gestiscono la directory e il DNS. Il DHCP è bilanciato al 50/50 tra i due server: se uno si ferma, l\'altro si fa carico di tutto il servizio. I siti Active Directory indirizzano ogni postazione al controller del proprio edificio.',
    'I permessi sulle cartelle seguono il metodo AGDLP e ogni utente vede solo le cartelle a cui ha accesso. Due criteri di gruppo limitano il pannello di controllo e il cestino.',
    'La messa in sicurezza non faceva parte della consegna: il firewall di Windows è disattivato sui server e sui router. In produzione bisognerebbe aprire solo le porte necessarie (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'I due edifici, i loro reparti e i server che si replicano.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Infrastruttura web virtualizzata',
  'summary' => 'Quattro macchine virtuali Debian su XCP-ng: gateway, WordPress, Nextcloud e server di backup.',
  'period' => 'Semestre 5',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho installato quattro macchine virtuali Debian sul cloud XCP-ng dell\'IUT: un gateway che fa da firewall e reverse proxy, un WordPress, un Nextcloud e un server di backup.',
    'Il gateway instrada tra la WAN e la rete interna con NAT tramite nftables. Ho tolto di proposito l\'accesso diretto a Internet alle macchine interne e le amministro con un salto SSH a chiave.',
    'La configurazione di rete saltava a ogni riavvio per un conflitto tra ifupdown e NetworkManager. Da allora tengo un solo gestore di rete per macchina.',
  ],
  'gallery' => [
    'Una sola macchina è esposta, le altre restano nella rete interna.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: due sedi Windows su Proxmox',
  'summary' => 'Dieci macchine virtuali su un solo Proxmox: una sede centrale e una filiale collegate da un tunnel IPsec, Active Directory in Server Core, condivisioni DFS e un bastion di amministrazione.',
  'period' => 'Semestre 5',
  'role' => 'Lavoro in coppia',
  'story' => [
    'La consegna era costruire il sistema informativo di un\'azienda fittizia, ACME.inc, con una sede centrale e una filiale. Tutto sta su un unico host Proxmox 9.2, dieci macchine virtuali in totale. L\'ho fatto in coppia.',
    'Ogni sede ha il suo pfSense e le sue VLAN. I due firewall sono collegati da un tunnel IPsec IKEv2 con un\'interfaccia VTI, e il filtraggio avviene per interfaccia. I due controller di dominio sono Windows Server Core: niente desktop, si amministrano in PowerShell da un bastion, via WinRM.',
    'Le condivisioni sono pubblicate in uno spazio dei nomi DFS e replicate tra le due sedi. I permessi seguono il metodo AGDLP. Li abbiamo verificati con quattro account di prova, da una postazione della sede e da una della filiale: ognuno ha esattamente gli accessi previsti. Si aggiungono le GPO, LAPS per l\'account amministratore locale, la firma SMB obbligatoria, la raccolta dei log di sicurezza, un job Veeam che salva il file server e una sintesi di hardening basata sulle guide dell\'ANSSI.',
    'Diverse cose si sono inceppate. Windows si era installato sul disco sbagliato, che abbiamo dovuto ampliare e ripartizionare con diskpart. La digitazione automatica nella console noVNC perdeva le maiuscole con la tastiera AZERTY, quindi abbiamo scritto i comandi a mano. Il bastion non si avviava finché non abbiamo corretto l\'impostazione della CPU della macchina virtuale.',
    'Stato all\'11 dicembre, giorno della dimostrazione: i due controller si replicano e le condivisioni sono raggiungibili dai due lati del tunnel. Restano aperti tre punti: la seconda radice DFS (l\'RPC dinamico è bloccato tra le sedi), gli strumenti RSAT sul bastion per mancanza di accesso a Internet e gli snapshot delle macchine. Ho scritto un piano di test macchina per macchina, con il risultato atteso di ogni comando. L\'abbiamo seguito durante la dimostrazione.',
  ],
  'gallery' => [
    'La sede e la filiale, collegate da un tunnel IPsec.',
  ],
],

'durcissement-linux' => [
  'title' => 'Hardening di server Debian',
  'summary' => 'Quattro laboratori su macchine Debian: GRUB, volume cifrato con LUKS, SSH, firewall nftables, port knocking, PKI e AppArmor.',
  'period' => 'Semestre 5',
  'role' => 'Laboratori',
  'story' => [
    'Quattro sessioni con lo stesso principio: partire da server Debian installati con le impostazioni predefinite e chiudere le porte una per una. Tutto gira in VirtualBox, con un reverse proxy, un server web, un server di backup e un bastion.',
    'Prima l\'avvio e il disco: una password su GRUB, volumi LVM, poi /var spostato su un volume cifrato con LUKS. Poi gli account: politica delle password, sudo delegato, SFTP chiuso in un chroot, limiti di risorse e secondo fattore TOTP su SSH.',
    'Sul lato rete, il firewall nftables scarta senza rispondere ciò che arriva dall\'esterno. Le porte SSH restano chiuse e si aprono solo dopo una sequenza di port knocking. Ho poi ritrovato quella sequenza in una cattura tcpdump: viaggia in chiaro. Il port knocking nasconde il servizio, non lo autentica, quindi dietro la chiave SSH resta obbligatoria.',
    'L\'ultima sessione centralizza i log con rsyslog, costruisce una PKI OpenSSL a due livelli con revoca e confina Apache con AppArmor. Il profilo Apache previsto dalla traccia non esisteva sulla mia Debian. L\'ho scritto a mano.',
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
  'summary' => 'Host Linux e Windows seguiti da Nagios e dall\'agente NCPA, poi uno switch Cisco seguito in SNMP con un allarme su trap.',
  'period' => 'Semestre 5',
  'role' => 'Laboratori',
  'story' => [
    'Primo laboratorio: un Nagios Core su Debian 13 deve sorvegliare un client Linux, un client Windows, il gateway, il DNS e il DHCP dell\'aula. Il modello di host fornito era incompleto. Gli host restavano grigi finché non ho aggiunto il comando di controllo.',
    'Il DNS e il DHCP sono testati tramite il loro servizio, non con un ping. Il comando check_dns non esisteva, quindi l\'ho dichiarato. Il client Windows bloccava il ping: il suo stato passa dall\'agente NCPA, che riporta anche CPU, memoria e disco. Alla fine, Nagios segue 8 host e 15 servizi, con una mappa della rete.',
    'Secondo laboratorio: Centreon e uno switch Cisco 2960 interrogato in SNMP v2c, con un servizio per interfaccia. Ho aggiunto un monitoraggio passivo. Quando qualcuno interroga lo switch con una community sbagliata, questo invia un trap, il servizio passa in critico e il log riporta l\'indirizzo del mittente.',
    'Due guasti mi hanno preso tempo. La macchina Centreon non otteneva più un indirizzo una volta collegata dietro lo switch: le ho dato un IP fisso. I controlli non partivano più dopo uno scarto di un\'ora dell\'orologio: è stato necessario riavviare i servizi.',
    'In Wireshark la community SNMP v2c si legge in chiaro. In produzione serve SNMPv3 con autenticazione e cifratura, più un elenco degli indirizzi autorizzati. La dashboard e le notifiche via mail erano facoltative e non le ho fatte.',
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
  'summary' => 'Ricognizione, enumerazione e cracking di password SIP su un FreePBX di laboratorio, poi hardening e nuovo test. Tutto su una rete isolata.',
  'period' => 'Semestre 5',
  'role' => 'In coppia',
  'story' => [
    'Il laboratorio ci mette nei panni degli auditor: un\'azienda fittizia fa testare il suo FreePBX 17. Tutto avviene in un ambiente di laboratorio isolato, senza uscita verso Internet, con una macchina attaccante e una macchina bersaglio. Avevamo montato quel FreePBX nel laboratorio precedente: interni, segreteria, risponditore automatico e cifratura SRTP.',
    'La ricognizione trova il server in pochi secondi, versione compresa, per via dell\'intestazione User-Agent. L\'enumerazione degli interni non dà nulla. Asterisk 22 usa solo PJSIP, che risponde allo stesso modo per un interno esistente e per uno sconosciuto. La traccia mirava al vecchio chan_sip, quindi abbiamo documentato perché l\'attacco fallisce.',
    'Le password predefinite erano solide e fail2ban era già attivo. Per la dimostrazione abbiamo indebolito di proposito un account di prova. Il suo segreto di quattro cifre cade subito, e una parola del dizionario cade al primo tentativo. Con quell\'account un softphone si registra e chiama un altro interno. Il segreto casuale di 32 caratteri ha resistito alle nostre tre tecniche.',
    'Sul lato difesa: segreti robusti ovunque, chiamate anonime disattivate, fail2ban di nuovo attivo. Non ci aspettavamo che fermare la jail di fail2ban la cancellasse: abbiamo dovuto riavviare l\'intero servizio per ritrovarla. Al nuovo test, il nostro indirizzo viene bannato al primo tentativo.',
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
  'summary' => 'Script Bash che creano ed eliminano, per un cliente, due ambienti di tre macchine virtuali configurate da cloud-init.',
  'period' => 'Semestre 5',
  'role' => 'Lavoro in coppia',
  'story' => [
    'La consegna: distribuire sull\'OpenStack dell\'IUT l\'infrastruttura di un cliente con un solo comando, e poterla eliminare in modo altrettanto pulito. Ci sono due ambienti indipendenti, test e prod. Ognuno ha un proxy, un server web e un database su Debian 13.',
    'Ogni ambiente ha la sua rete privata e il suo router. I gruppi di sicurezza applicano il privilegio minimo: solo il proxy è raggiungibile dall\'esterno, il server web accetta solo il proxy e il database accetta PostgreSQL solo dal server web. cloud-init installa i pacchetti e crea tre utenti i cui diritti sudo cambiano secondo la macchina e l\'ambiente.',
    'La mia parte: la validazione degli argomenti e della configurazione, i nomi delle risorse, la rete, i gruppi di sicurezza, i modelli cloud-init e l\'orchestrazione dei due script. Ho anche gestito il repository e i merge.',
    'Lo script rifiuta di partire se le chiavi SSH non sono compilate o se l\'ambiente esiste già. L\'eliminazione si può rilanciare senza errori. Abbiamo rifatto tutto da un clone pulito del repository. Abbiamo usato Claude per scrivere e rileggere parte del codice, e il README lo dice.',
    'I servizi sono installati, non configurati: PostgreSQL ascolta solo su localhost e nginx mostra la sua pagina predefinita. È scritto nei limiti del README. Nello stesso modulo ho distribuito una macchina Azure in tre modi: dal portale, da riga di comando e con un modello Bicep.',
  ],
  'gallery' => [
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
    'Il protocollo non cambia: un flusso TCP di 30 secondi con iperf e, in ogni punto, il segnale, il rapporto segnale/rumore e la modulazione negoziata. A 1 m in 5 GHz, il Cisco dà circa 70 Mb/s per 144 Mb/s negoziati. La velocità utile si aggira sulla metà di quella mostrata.',
    'Una parete in cartongesso costa da 9 a 12 dB. Due client che trasmettono insieme si dividono la velocità, non la sommano. Passare da 20 a 40 MHz raddoppia la velocità negoziata, ma in pratica abbiamo guadagnato solo il 28 %.',
    'Sull\'UniFi non c\'è alcun comando da digitare: il controller adotta l\'access point e gli invia la configurazione. Il nostro client negoziava fino a 866 Mb/s a 80 MHz, e non abbiamo mai misurato più di 35 Mb/s. Il limite era altrove, non nel collegamento radio. Non l\'abbiamo individuato.',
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
  'summary' => 'Un centralino Yeastar montato in laboratorio e collegato a un trunk SIP di un operatore, con chiamate verificate nei due sensi.',
  'period' => 'Novembre 2026',
  'role' => 'Alternanza presso AMGCOM',
  'story' => [
    'AMGCOM, dove svolgo l\'alternanza, installa telefonia e accessi a Internet. L\'azienda distribuisce già una soluzione di centralino e vuole sapere se Yeastar può completare la sua offerta. Devo montare un centralino di prova e arrivare fino alle chiamate reali.',
    'Ho installato Yeastar P-Series Software Edition in una macchina virtuale VMware. Il centralino arriva con un indirizzo fisso che non corrispondeva alla rete dell\'ufficio. Ho allineato la rete NAT di VMware al suo piano di indirizzamento invece di toccare la rete aziendale.',
    'Attivata la licenza di prova, ho creato gli interni e registrato un softphone, per provare senza toccare i telefoni in servizio. Il trunk SIP dell\'operatore non si registrava: al primo salvataggio, il campo del server aveva mantenuto un vecchio valore. Bisogna anche dichiarare all\'operatore l\'indirizzo pubblico del sito. Altrimenti il trunk si registra, ma le chiamate in uscita non passano.',
    'Le chiamate in entrata e in uscita funzionano, nonostante il NAT. Resta da verificare l\'audio su una chiamata lunga, provare il risponditore automatico, la coda e la segreteria, poi scrivere il confronto con la soluzione attuale. Questo lavoro è la base della mia tesi di alternanza.',
  ],
  'gallery' => [
    'Il percorso di una chiamata, dal softphone alla rete telefonica.',
    'I cinque interni creati nello Yeastar.',
    'MicroSIP, registrato sull\'interno 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Mettere in sicurezza un sistema informativo',
  'summary' => 'Cluster di firewall ridondante, cinque DMZ, WAF, PKI e SIEM su un\'infrastruttura di e-commerce.',
  'period' => 'Semestre 4',
  'role' => 'Gruppo di tre',
  'story' => [
    'In un gruppo di tre, abbiamo creato otto macchine virtuali per rafforzare l\'infrastruttura web di un rivenditore di pneumatici.',
    'L\'insieme comprende due firewall OPNsense in cluster con failover automatico, cinque DMZ separate, un WAF ModSecurity con le regole OWASP davanti ai server web, una PKI per i certificati client e un Active Directory su LDAPS. Tutta l\'amministrazione passa da un bastion con autenticazione a due fattori.',
    'Ho centralizzato il monitoraggio in Wazuh per correlare i log del firewall, del WAF e dell\'SFTP e sorvegliare l\'integrità dei file.',
    'Ho imparato a progettare una difesa a più livelli prima di scegliere gli strumenti.',
  ],
  'gallery' => [
    'Cinque DMZ separate, dietro due firewall ridondanti.',
    'I flussi autorizzati e l\'invio dei log a Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Rete sicura multisede',
  'summary' => 'Sede centrale e negozi collegati in VPN IPsec, accesso remoto a due fattori, navigazione filtrata.',
  'period' => 'Semestre 3',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho collegato una sede centrale ai suoi negozi in VPN, per una catena che prevede di aprirne 90.',
    'La sede gira su OPNsense e i negozi su pfSense, collegati da tunnel IPsec AES-256, con accesso remoto OpenVPN protetto da due fattori e navigazione filtrata da un proxy Squid.',
    'I tunnel non si stabilivano tra OPNsense e pfSense. Leggendo i log ho scoperto che i due non usavano lo stesso formato di identificativo; ho risolto forzando l\'ID del peer per indirizzo IP.',
    'Da allora comincio la diagnosi di una VPN dai suoi log.',
  ],
  'gallery' => [
    'La sede, i due negozi e l\'accesso remoto.',
  ],
],

'retro-rf' => [
  'title' => 'Reverse engineering di un telecomando RF',
  'summary' => 'Cattura, decodifica e ritrasmissione di una trama a 433 MHz con la radio definita via software.',
  'period' => 'Semestre 3',
  'role' => 'Progetto in coppia',
  'story' => [
    'In coppia, con due moduli SDR ADALM-Pluto, ho catturato il segnale di un telecomando a 433 MHz per decodificarlo e poi ritrasmetterlo.',
    'Dopo la cattura, abbiamo demodulato la trama in Universal Radio Hacker per ricostruirne la struttura (preambolo, indirizzo e comando) prima di ritrasmetterla da GNU Radio.',
    'La trasmissione ha funzionato solo rispettando il protocollo EV1527 del componente: il LED del ricevitore si è acceso. Un codice fisso può quindi essere ritrasmesso a piacere.',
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
  'summary' => 'Un dispositivo Arduino, un server Java e un client desktop uniti da un protocollo scritto da noi.',
  'period' => 'Semestre 3',
  'role' => 'Progetto di gruppo',
  'story' => [
    'Ho progettato una cassetta postale che avvisa appena arriva la posta.',
    'Un Arduino Mega porta i sensori di apertura e di presenza della posta insieme a una serratura a servomotore, e invia un messaggio sul collegamento seriale. Un server Java lo riceve, lo registra e aggiorna lo stato; un client Java Swing mostra tutto in diretta e blocca la cassetta a distanza.',
    'Gran parte del lavoro ha riguardato il protocollo applicativo, dal formato dei frame alla gestione degli errori, e la sua modellazione UML. Ho imparato a progettare un protocollo prima di scriverne il codice.',
  ],
  'stack' => [4 => 'Collegamento seriale'],
  'gallery' => [
    'L\'architettura: la cassetta, il server e l\'app.',
    'Lo sblocco a distanza, messaggio per messaggio.',
    'Il mockup dell\'app Android.',
    'Il formato dei messaggi scambiati.',
  ],
],

'pentest' => [
  'title' => 'Metodologia del penetration test',
  'summary' => 'Ricognizione, mappatura dei servizi e forza bruta in un laboratorio isolato.',
  'period' => 'Semestre 3',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho scoperto il pentesting su Kali Linux, in un ambiente di test isolato.',
    'Tutto ruotava attorno al metodo: delimitare il bersaglio, fare la ricognizione, mappare i servizi esposti e poi provare un accesso a forza bruta.',
    'L\'ho svolto in parallelo alle SAÉ difensive e ho ritrovato le tracce dei miei stessi attacchi negli avvisi del SIEM. Aver condotto l\'attacco in prima persona mi aiuta quando passo dal lato della difesa.',
  ],
  'stack' => [1 => 'Ricognizione'],
  'gallery' => [
    'Le tappe seguite, dalla definizione alla rilettura degli allarmi.',
  ],
],

'playlists' => [
  'title' => 'Gestore di playlist',
  'summary' => 'Un\'applicazione Python a riga di comando su MySQL, alimentata da un\'importazione CSV.',
  'period' => 'Semestre 2',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho creato un\'applicazione Python a riga di comando per gestire un catalogo di brani e comporre playlist su un database MySQL.',
    'Prima ho modellato lo schema relazionale, poi ho scritto uno script che crea il database e le tabelle e importa il catalogo da un CSV, tutto ripetibile con un solo comando su una macchina vuota.',
    'Ne conservo due riflessi: separare l\'accesso ai dati dall\'interfaccia e scrivere una documentazione di installazione abbastanza chiara perché qualcun altro possa ricostruire tutto senza di me.',
  ],
  'gallery' => [
    'Le quattro tabelle del database e i loro legami.',
  ],
],

'wifi-campus' => [
  'title' => 'Studio del Wi-Fi del campus',
  'summary' => 'Misure di potenza, bilancio di collegamento e modellazione della copertura radio dell\'IUT.',
  'period' => 'Semestre 1',
  'role' => 'Progetto di gruppo',
  'story' => [
    'Ho misurato collegamenti reali, sia radio sia cablati.',
    'Sul lato radio ho individuato tre access point nascosti, misurato la potenza in dBm attraverso vari ostacoli e poi modellato la copertura in UniFi Design Center a partire dalle piante dell\'edificio.',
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
  'summary' => 'Segmentazione in VLAN, routing 802.1Q e procedura di ripristino dopo un guasto.',
  'period' => 'Semestre 1',
  'role' => 'Progetto individuale',
  'story' => [
    'Ho costruito in Cisco Packet Tracer la rete completa di una PMI fittizia di dieci postazioni.',
    'Ha quattro VLAN, una per reparto, con un piano di indirizzamento dimensionato reparto per reparto, routing inter-VLAN su 802.1Q e PortFast sulle porte di accesso.',
    'La consegna comprende un documento di ripristino dopo un crash: una procedura passo passo, comandi inclusi. Quasi tutti i progetti successivi mi hanno richiesto questo tipo di documento.',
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
    'Il server usa Debian 13. UFW rifiuta tutto il traffico in ingresso tranne l\'interfaccia Tailscale, più un accesso SSH di emergenza dalla rete locale. Nessun servizio è esposto su Internet.',
    'Ollama carica un solo modello alla volta e lo scarica dopo cinque minuti, altrimenti la memoria si riempie. Ho misurato quattro modelli quantizzati in Q4. Un modello da 3 miliardi di parametri genera da 7,5 a 7,9 token al secondo, uno da 7 miliardi scende a 3,5. Open WebUI fa da interfaccia e Kiwix serve Wikipedia in francese offline, un file da 55 GB.',
    'Diverse cose si sono inceppate. Il download dei modelli falliva per via di indirizzi NAT64 che Ollama rifiuta: sono passato a un download diretto con verifica dello sha256. La generazione di immagini su CPU richiedeva 24 secondi per immagine con un risultato insufficiente, quindi l\'ho disinstallata. Uno strumento OSINT in container ha smesso di rispondere quando il suo fornitore di IA remoto ha chiuso. L\'ho ricollegato all\'Ollama locale, con una regola del firewall limitata alla sottorete Docker.',
    'Una dashboard Flask mostra lo stato di ogni servizio e uno storico di memoria, CPU e disco. Gli strumenti di penetration test del laboratorio non partono mai da soli: li avvio a mano, sulle mie macchine. Con 8 GB, ogni servizio aggiunto è un compromesso. Per questo annoto ogni modifica con il comando che la annulla.',
  ],
  'gallery' => [
    'I servizi della macchina e le velocità misurate.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, bot che controlla gli annunci dell\'usato',
  'summary' => 'Un bot che sorveglia Vinted, eBay e Leboncoin, dà a ogni annuncio un voto su 100 e avvisa su Discord, iPhone e mail.',
  'period' => 'Da ottobre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'Cercavo hardware usato senza passare le serate sui siti di annunci. Prima di scrivere una riga, ho provato ogni piattaforma dal vivo. La vecchia API di Vinted restituiva un errore 404, cosa che rompe la maggior parte dei progetti esistenti. Leboncoin risponde con un captcha fin dalla prima richiesta.',
    'Quindi ho scritto il bot invece di riprenderne uno. Vinted passa dalla sua API interna, eBay dalla sua API ufficiale. Per Leboncoin non aggiro nulla: il bot legge via IMAP gli avvisi mail ufficiali della piattaforma.',
    'I progetti esistenti avvisano in base a parole chiave. Io volevo un giudizio sul prezzo. Il punteggio confronta l\'annuncio con la mediana degli annunci dello stesso modello già visti, dopo aver normalizzato i titoli. Oltre il 60 % di sconto il punteggio scende: un annuncio troppo bello è più spesso una truffa che un affare. Contano anche la valutazione del venditore, la descrizione, le foto e la freschezza.',
    'Il bot gira come servizio systemd sul mio VPS. Ha tre canali e tre soglie: Discord da 55, una notifica iPhone tramite ntfy da 70, una mail da 85. Avvisa, non compra nulla.',
    'I limiti sono scritti nel README. L\'API di Vinted può cambiare senza preavviso, quindi il bot registra l\'errore invece di restituire una lista vuota. Le liste di parole chiave mancano un semplice refuso: durante i test, un annuncio di hardware bloccato è sfuggito per una lettera di troppo.',
  ],
  'gallery' => [
    'Il percorso di un annuncio, dalla fonte all\'avviso.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: pulizia reversibile e launcher modificato',
  'summary' => 'Una TV Android 11 liberata dalla pubblicità tramite ADB, senza root, con un launcher open source che ho esteso in Java.',
  'period' => 'Dicembre 2026',
  'role' => 'Progetto personale',
  'story' => [
    'La TV di famiglia, una Continental Edison 4K con Android 11, mostrava pubblicità e consigli già nella schermata iniziale. I miei vincoli: niente root, niente flash, tutto reversibile, e non rompere nulla di ciò che la famiglia usa.',
    'Sono partito da CleanYourTV, un progetto open source con licenza MIT che pilota la TV in ADB tramite Wi-Fi. Il codice di base non è mio. I pacchetti vengono disattivati, mai disinstallati: otto in totale, con un backup prima della prima modifica e uno script di ripristino.',
    'Un incidente mi ha fermato. La schermata iniziale ricadeva su un\'attività di ripristino e lo script annullava tutto. La causa: la rete Wi-Fi salvata apparteneva al pacchetto che volevo disattivare. Toglierlo avrebbe tolto il Wi-Fi, quindi ADB. Ho fatto dimenticare e reinserire la rete perché cambiasse proprietario, ho verificato con dumpsys e ho ripreso.',
    'Le mie aggiunte al launcher, in Java: una galleria di sfondi con anteprima, un colore del testo che segue la luminosità dello sfondo e un lettore video in loop. Il launcher non chiede alcun permesso di rete e l\'APK resta sotto i 640 KB. Per la condivisione dello schermo da Windows ho letto i repository e i permessi di ogni candidato, poi ho scartato quelli non collaudati.',
    'Alla fine il debug è disattivato e uno script conferma che la porta 5555 è chiusa. Un ADB lasciato aperto sulla rete avrebbe vanificato tutto il resto.',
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
  'summary' => 'Audit di rete e smontaggio di un box Android di mia proprietà: una condivisione Samba aperta in scrittura e un reflash Linux in attesa di un accesso UART.',
  'period' => 'Da ottobre 2026',
  'role' => 'Progetto personale, hardware di mia proprietà',
  'story' => [
    'In casa c\'era un decoder IPTV con l\'abbonamento scaduto. Si avvia e si collega al Wi-Fi, ma la sua applicazione non raggiunge più il portale. È hardware mio, provato sulla mia rete. Ne ho fatto un esercizio.',
    'Una scansione nmap completa mostra solo due porte aperte, quelle della condivisione file. Dietro c\'è un Samba 3.5.11 del 2011 che parla solo SMBv1, senza firma e con accesso ospite. Ho creato una cartella nella memoria senza autenticarmi. Qualsiasi dispositivo della rete locale può quindi leggere e scrivere lì.',
    'Ho provato a installare un\'applicazione lasciando un APK tramite quella condivisione. Il file arriva, ma il firmware non offre alcun modo di installarlo: niente ADB, niente opzioni sviluppatore. Così ho aperto il box. Il processore è un HiSilicon Hi3798M V100, con una eMMC da 4 GB.',
    'Installarci Linux è possibile sulla carta. Non esiste un\'immagine pronta e un avvio protetto può bloccare tutto: lo dirà solo la porta seriale. Aspetto un adattatore USB-TTL a 3,3 V per leggere il log di avvio. Nel frattempo ho scritto l\'elenco di ciò che il produttore avrebbe dovuto correggere sulla condivisione.',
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
    'Ho costruito un gioco di allenamento a partire da quegli appunti: 539 quiz a risposta multipla, i sei checkpoint, un esame di prova, schede, laboratori, un terminale Cisco simulato, esercizi su sottoreti e IPv6 e tre minigiochi in 3D. Delle carte Leitner fanno tornare i concetti a intervalli.',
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
  'summary' => 'Una chiavetta USB con ESP32-S3 per dimostrazioni di sensibilizzazione BadUSB, comandata da un\'interfaccia web.',
  'period' => 'Da novembre 2026',
  'role' => 'Progetto personale, uso didattico',
  'story' => [
    'Il T-Dongle S3 di LilyGO è una chiavetta USB costruita attorno a un ESP32-S3, con un piccolo schermo, un LED e un lettore microSD. Il suo controller USB OTG le permette di presentarsi come una tastiera: la base di un BadUSB.',
    'La uso per dimostrazioni di sensibilizzazione con il firmware libero FleaByte: interfaccia web offline, payload DuckyScript, layout di tastiera AZERTY francese. Il payload dimostrativo apre il Blocco note e scrive un messaggio, niente di distruttivo.',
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
    'Sulla PS4 mi appoggio a GoldHEN, un homebrew enabler open source il cui repository è linkato più in basso. Il lavoro è in corso: qui descriverò l\'hardware e il metodo una volta concluso.',
  ],
  'gallery' => [
    'A che punto è ogni console.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip su Switch Lite',
  'summary' => 'Modchip RP2040 installato con microsaldatura, dump della NAND ed emuMMC isolata con Atmosphère.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho installato un modchip su una Switch Lite, interamente a mano.',
    'La scheda PicoFly è basata su un RP2040 e si collega al punto di test del processore con filo da 0,1 mm. Le piazzole misurano una frazione di millimetro e una sola saldatura fredda impedisce alla console di avviarsi.',
    'Ho comprato la scheda PicoFly RP2040 su AliExpress.',
    'Quando il glitch ha funzionato, ho fatto il dump della NAND, salvato le chiavi della console e partizionato una scheda SD per ospitare una emuMMC: il sistema originale resta intatto da una parte, l\'ambiente modificato dall\'altra.',
    'Ne ho ricavato la microsaldatura al microscopio stereoscopico e una regola di isolamento: niente di ciò che si fa sulla partizione modificata deve mai raggiungere quella originale.',
  ],
  'stack' => [2 => 'Microsaldatura'],
  'gallery' => [
    'Le prove si fanno su una copia, il sistema originale resta intatto.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak di un iPhone 7',
  'summary' => 'Jailbreak rootless di un iPhone 7 con Dopamine, e ciò che ha sostituito Cydia.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho fatto il jailbreak di un vecchio iPhone 7 con Dopamine, un jailbreak open source pubblicato da opa334.',
    'Dopamine è rootless e semi-untethered: non tocca il volume di sistema, installa i suoi file a parte e si riavvia dalla sua app dopo ogni riavvio del telefono. Supporta l\'iPhone 7 (chip A10) con iOS 15, l\'ultima versione principale ricevuta da questo telefono.',
    'Per anni Cydia, l\'app di Jay Freeman (saurik), è stata il gestore di pacchetti dei tweak. I jailbreak rootless usano Sileo o Zebra, che installano pacchetti Debian da repository APT.',
    'Ne ricavo come iOS isola il sistema, tra sandbox, firma del codice e volume di sistema sigillato, e perché un jailbreak recente evita di scriverci.',
  ],
  'stack' => [3 => 'Jailbreak rootless'],
  'links' => [1 => 'Sito ufficiale di Dopamine', 2 => 'Cydia, di saurik'],
  'gallery' => [
    'Un jailbreak rootless lascia il sistema intatto.',
  ],
],

'jellyfin' => [
  'title' => 'Server Jellyfin',
  'summary' => 'Un vecchio PC trasformato in media server, raggiungibile da remoto in HTTPS.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho riciclato un vecchio PC come media server di casa, soprattutto per smettere di pagare abbonamenti.',
    'Jellyfin gira su Linux dietro un reverse proxy Nginx che espone l\'accesso remoto in HTTPS. Ho attivato la transcodifica hardware per adattare il flusso alla connessione e creato account separati per la famiglia.',
    'Ho imparato a rendere accessibile dall\'esterno un servizio self-hosted tramite un reverse proxy.',
  ],
  'gallery' => [
    'Il server, in casa e da fuori.',
  ],
],

'nvr' => [
  'title' => 'Videoregistratore domestico',
  'summary' => 'Un NVR locale per le mie telecamere TAPO in RTSP, consultato tramite VPN.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho trasformato un altro vecchio PC in videoregistratore per le mie telecamere.',
    'Le telecamere TP-Link TAPO inviano flussi RTSP a una macchina Linux Mint; script Bash li registrano di continuo e ruotano le registrazioni perché il disco non si riempia mai. Tutto resta in locale, mai nel cloud.',
    'Consulto le telecamere tramite VPN, senza aprire porte sul router, e controllo l\'intera catena.',
  ],
  'gallery' => [
    'La registrazione e la consultazione via VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Rimessa a nuovo di un ThinkPad T480s',
  'summary' => 'Un portatile usato ricostruito, in dual boot Linux e Windows.',
  'role' => 'Progetto personale',
  'story' => [
    'Ho comprato un ThinkPad T480s usato e l\'ho ricostruito da solo.',
    'L\'ho smontato del tutto, ho montato 16 GB di RAM e un SSD NVMe da 512 GB e ho sostituito la batteria interna. Poi ho installato un dual boot Linux Mint e Windows 11 su GPT con le impostazioni UEFI corrispondenti.',
    'È la macchina che uso ogni giorno. Da allora scelgo e sostituisco da solo i componenti.',
  ],
  'gallery' => [
    'I pezzi cambiati e i due sistemi installati.',
  ],
],

'ce-site' => [
  'title' => 'La creazione di questo sito',
  'summary' => 'Un portfolio in PHP senza build, in sei lingue, con un desktop in stile macOS, una schermata Home in stile iOS e la mia area riservata su MySQL.',
  'period' => 'Dal 2025',
  'role' => 'Progetto personale',
  'story' => [
    'Ho scritto questo sito in PHP senza framework né fase di build: i file vanno su IONOS così come sono. Esiste in sei lingue, e uno script blocca la pubblicazione finché manca una traduzione.',
    'La home è un desktop in stile macOS: barra dei menu, Dock con ingrandimento, finestre che si trascinano e si riducono con l\'effetto genio. Sul telefono diventa una schermata Home di iOS su due pagine, con la ricerca scorrendo verso il basso e il selettore di app scorrendo verso l\'alto. È tutto JavaScript nativo; solo il globo dei progetti usa three.js, e il sito classico mantiene GSAP per le sue animazioni.',
    'Dietro «Area riservata» c\'è una dashboard autenticata con sessione PHP su MySQL: promemoria, un calendario sincronizzato con l\'orario dell\'IUT, note, monitoraggio della ricerca di apprendistato e un lettore del mio vault Obsidian collegato a GitHub.',
    'Sul fronte sicurezza, ogni script inline porta un nonce CSP, le intestazioni sono rigorose (CSP, HSTS), il modulo passa da Cloudflare Turnstile e nessun segreto arriva nel browser. Il codice della parte pubblica è su GitHub, senza i file di configurazione né l\'area riservata.',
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
    'È stata la mia prima prova di concetto HID, prima del T-Dongle S3. L\'ho realizzata in un ambiente di test isolato per un laboratorio di sensibilizzazione.',
    'Un microcontrollore programmato come HID si presenta come una tastiera e digita uno script appena viene collegato. Non è mai stato eseguito altrove che sulla mia macchina.',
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
