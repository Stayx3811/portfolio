<?php
/* Projets en espagnol. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, sonda de detección de red y Wi-Fi',
  'summary' => 'Una sonda que detecta los aparatos desconocidos cruzando la red cableada y el Wi-Fi de 2,4 GHz, sin instalar nada en los ordenadores.',
  'role' => 'Jefe de proyecto, equipo de cuatro',
  'story' => [
    'Para proteger una red hay que saber qué está conectado en este momento. Las herramientas de inventario clásicas solo ven las máquinas declaradas, porque dependen de un pequeño programa instalado en cada una. Un aparato pirata no lo tiene.',
    'AURA parte de NetAlertX, que ve las máquinas que llegan a la red cableada, y añade lo que le falta: escuchar el Wi-Fi con una sonda Kismet en una Raspberry Pi, cruzar las dos fuentes, cartografiar el sitio y lanzar alertas.',
    'Cuatro escenarios de demostración guían el proyecto: un aparato desconocido que se conecta, un punto de acceso Wi-Fi pirata rastreado hasta la toma del switch a la que está conectado, una conexión compartida que esquiva el cortafuegos y un switch no declarado, delatado por varios aparatos detrás de la misma toma.',
    'Dirijo el equipo y desarrollo el panel de supervisión: una API FastAPI, una base SQLite, topología, cronología, cuentas y registro de conexiones. Desde la versión 3.1, cinco inicios de sesión fallidos seguidos abren un incidente para los administradores.',
    'Dirigir a cuatro personas durante un año me enseña tanto como el código: repartir el trabajo en lotes, llevar un registro de cambios, probar antes de fusionar (más de 200 pruebas automáticas por ahora) y presentar el trabajo ante un tribunal.',
  ],
  'links' => [0 => 'Sitio del proyecto'],
],

'kifaitoo-windows' => [
  'title' => 'Red Windows en dos sedes',
  'summary' => 'Un dominio Active Directory en dos edificios, con servicios de red (DNS, DHCP) duplicados por si uno falla.',
  'period' => 'Semestre 5',
  'role' => 'Proyecto de SAÉ',
  'story' => [
    'La empresa ficticia Kifaitoo ocupa dos edificios, Barnave y Alpes. Di a cada departamento su propia subred, del tamaño adecuado (VLSM), y uní las dos sedes con dos routers Windows y rutas estáticas.',
    'Dos controladores de dominio Windows Server 2025 se encargan del directorio y del DNS. El DHCP se reparte al 50/50 entre los dos servidores: si uno cae, el otro asume todo el servicio. Los sitios de Active Directory dirigen cada equipo al controlador de su edificio.',
    'Los permisos de las carpetas pasan por grupos (método AGDLP) y cada usuario solo ve las carpetas a las que tiene acceso. Dos reglas enviadas por el dominio (GPO) limitan el panel de control y la papelera.',
    'El enunciado no pedía reforzar la seguridad: el cortafuegos de Windows está desactivado en los servidores y los routers. En producción, habría que abrir solo los puertos necesarios (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'Los dos edificios, sus servicios y los servidores que se replican.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Infraestructura web virtualizada',
  'summary' => 'Cuatro máquinas virtuales Debian en XCP-ng: una pasarela, un WordPress, un Nextcloud y un servidor de copias de seguridad.',
  'period' => 'Semestre 5',
  'role' => 'Proyecto individual',
  'story' => [
    'Instalé cuatro máquinas virtuales Debian en la nube XCP-ng del IUT. La primera hace de pasarela: filtra el tráfico y envía a cada visitante al sitio correcto. Las otras tres alojan un WordPress, un Nextcloud y las copias de seguridad.',
    'La pasarela une el exterior y la red interna, con nftables. Corté a propósito el acceso directo a Internet de las demás máquinas. Para administrarlas, paso primero por la pasarela, por SSH con una clave.',
    'La red se caía en cada reinicio: dos herramientas, ifupdown y NetworkManager, se peleaban por la configuración. Desde entonces, dejo solo una por máquina.',
  ],
  'gallery' => [
    'Los recursos utilizados, vistos en Xen Orchestra.',
    'Solo una máquina está expuesta, las demás quedan en la red interna.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: dos sedes Windows en Proxmox',
  'summary' => 'Diez máquinas virtuales en un solo Proxmox: una sede y una filial unidas por un túnel cifrado, un Active Directory, carpetas compartidas y un equipo reservado para la administración.',
  'period' => 'Semestre 5',
  'role' => 'Trabajo en pareja',
  'story' => [
    'El encargo era montar el sistema de información de una empresa ficticia, ACME.inc, con una sede central y una filial. Todo cabe en un único host Proxmox 9.2, diez máquinas virtuales en total. Lo hice en pareja.',
    'Cada sede tiene su cortafuegos pfSense y sus redes separadas (VLAN). Un túnel cifrado IPsec une las dos y cada interfaz tiene sus propias reglas de filtrado. Los dos controladores de dominio funcionan con Windows Server Core, es decir, sin escritorio: se administran en PowerShell desde un bastión, una máquina reservada para eso.',
    'Las carpetas compartidas se copian entre las dos sedes (DFS) y los permisos pasan por grupos (método AGDLP). Los comprobamos con cuatro cuentas de prueba, desde un puesto de la sede y otro de la filial: cada una tiene exactamente los accesos previstos. A eso se suman directivas de grupo, una contraseña de administrador distinta en cada máquina (LAPS), la firma obligatoria de los intercambios de archivos (SMB), la recogida de los registros de seguridad, una copia Veeam del servidor de archivos y una síntesis de seguridad basada en las guías de la ANSSI.',
    'Varias cosas se atascaron. Windows se había instalado en el disco equivocado, que hubo que ampliar y volver a dividir con diskpart. La escritura automática en la consola perdía las mayúsculas con un teclado AZERTY, así que tecleamos los comandos a mano. El bastión se negaba a arrancar hasta que corregimos el ajuste del procesador de la VM.',
    'Estado a 11 de diciembre, día de la demostración: los dos controladores se sincronizan y las carpetas compartidas son accesibles desde ambos lados del túnel. Quedan tres puntos abiertos: la segunda raíz DFS (hay un flujo bloqueado entre las sedes), las herramientas de administración del bastión, que necesitan acceso a Internet, y las instantáneas de las VM. Escribí un plan de pruebas máquina por máquina, con el resultado esperado de cada comando. Nos sirvió de guion para la demostración.',
  ],
  'gallery' => [
    'Prueba de acceso a la carpeta compartida, con una cuenta ficticia.',
    'La sede y la filial, unidas por un túnel IPsec.',
  ],
],

'durcissement-linux' => [
  'title' => 'Bastionado de servidores Debian',
  'summary' => 'Cuatro prácticas para proteger servidores Debian: arranque protegido, disco cifrado, SSH, cortafuegos, certificados y permisos de Apache reducidos.',
  'period' => 'Semestre 5',
  'role' => 'Prácticas',
  'story' => [
    'Cuatro sesiones con la misma idea: partir de servidores Debian instalados por defecto y cerrar las puertas una a una. Todo corre en VirtualBox, con un proxy inverso, un servidor web, un servidor de copias y un bastión.',
    'Primero el arranque y el disco: una contraseña en GRUB, volúmenes LVM y después /var trasladado a un volumen cifrado con LUKS. Luego las cuentas: contraseñas más exigentes, permisos de administrador limitados (sudo), transferencias de archivos encerradas en una sola carpeta (SFTP), límites de recursos y un código de un solo uso (TOTP) para conectarse por SSH.',
    'En la red, el cortafuegos nftables ignora sin responder lo que llega de fuera. Los puertos SSH permanecen cerrados y solo se abren tras una serie de conexiones en el orden correcto: es el port knocking. Después encontré esa serie en una captura del tráfico, porque circula en claro. El port knocking oculta el servicio pero no comprueba quién se conecta, así que la clave SSH sigue siendo obligatoria detrás.',
    'La última sesión reúne los registros en un servidor con rsyslog, crea una autoridad de certificación de dos niveles con OpenSSL, capaz de anular un certificado, y limita lo que Apache puede hacer con AppArmor. El perfil de Apache previsto en el enunciado no existía en mi Debian. Lo escribí a mano.',
    'La autenticación SSH por host me frenó en tres detalles: permisos de archivo, un archivo que faltaba en uno de los destinos y la dirección IP que hay que declarar además del nombre cuando la resolución DNS está desactivada. Apunté cada trampa en una ficha, con el comando que la resuelve.',
  ],
  'gallery' => [
    'El proxy y el bastión filtran todo lo que llega de fuera.',
    'El registro de knockd: la secuencia correcta de puertos abre SSH y otra lo cierra.',
    'Con la clave, la conexión funciona. Sin ella, se rechaza.',
    'AppArmor activo: desde Apache, un script ya no puede escribir ni ejecutar comandos.',
    'El servidor web responde en TLS 1.3, con un certificado firmado por la autoridad de la práctica.',
  ],
],

'supervision-nagios' => [
  'title' => 'Supervisión con Nagios y Centreon',
  'summary' => 'Máquinas Linux y Windows vigiladas por Nagios y después un switch Cisco vigilado por Centreon, con una alerta si la contraseña es incorrecta.',
  'period' => 'Semestre 5',
  'role' => 'Prácticas',
  'story' => [
    'Primera práctica: un Nagios Core en Debian 13 debe vigilar un cliente Linux, un cliente Windows, la pasarela y el DNS y el DHCP del aula. La plantilla de host que nos dieron estaba incompleta. Los equipos seguían en gris hasta que añadí el comando de comprobación.',
    'El DNS y el DHCP se prueban por su servicio, no con un ping. El comando check_dns no existía, así que lo declaré. El cliente Windows bloqueaba el ping: su estado pasa por el agente NCPA, que también informa de CPU, memoria y disco. Al final, Nagios vigila 8 equipos y 15 servicios, con un mapa de la red.',
    'Segunda práctica: Centreon y un switch Cisco 2960, consultado por SNMP v2c, con un control por puerto. También añadí lo contrario: cuando alguien consulta el switch con una contraseña SNMP incorrecta (la «comunidad»), el propio switch avisa, el servicio pasa a crítico y el registro da la dirección del emisor.',
    'Dos averías me llevaron tiempo. La máquina de Centreon dejó de recibir dirección al conectarla detrás del switch: le puse una IP fija. Las comprobaciones dejaron de ejecutarse tras un desfase de reloj de una hora: hubo que reiniciar los servicios.',
    'En Wireshark, esa contraseña SNMP v2c se lee en claro. En producción hace falta SNMPv3, que comprueba la identidad y cifra, con una lista de direcciones autorizadas. El panel y los avisos por correo eran opcionales y no los hice.',
  ],
  'gallery' => [
    'Nagios: estado de las máquinas. El cliente Windows no responde.',
    'El mapa de las máquinas supervisadas.',
    'Centreon: un intento de conexión SNMP sospechoso dispara una alerta crítica.',
    'El agente NCPA en Windows: disco, memoria y procesador.',
  ],
],

'audit-ipbx' => [
  'title' => 'Auditoría de seguridad de una centralita IP con SIPVicious',
  'summary' => 'Búsqueda del servidor, de las extensiones y de las contraseñas en una centralita FreePBX de prácticas, y después corrección y nueva prueba. Todo en una red aislada.',
  'period' => 'Semestre 5',
  'role' => 'En pareja',
  'story' => [
    'La práctica nos pone en el papel de auditores: una empresa ficticia hace probar su FreePBX 17. Todo ocurre en un entorno de prácticas aislado, sin salida a Internet, con una máquina atacante y una máquina objetivo. Habíamos montado ese FreePBX en la práctica anterior: extensiones, buzón de voz, operadora automática y cifrado SRTP.',
    'El rastreo encuentra el servidor en segundos, versión incluida, porque él mismo la anuncia en sus respuestas (cabecera User-Agent). La búsqueda de extensiones no da nada: Asterisk 22 ya solo usa PJSIP, que responde lo mismo para una extensión existente que para una desconocida. El enunciado apuntaba al módulo antiguo, chan_sip, así que explicamos por escrito por qué falla el ataque.',
    'Las contraseñas por defecto eran sólidas y fail2ban ya estaba activo. Para la demostración debilitamos a propósito una cuenta de prueba. Su secreto de cuatro cifras cae enseguida, y una palabra de diccionario cae al primer intento. Con esa cuenta, un softphone se registra y llama a otra extensión. El secreto aleatorio de 32 caracteres resistió nuestras tres técnicas.',
    'En la defensa: contraseñas fuertes en todas partes, llamadas anónimas desactivadas y fail2ban reactivado. Una sorpresa por el camino: detener una regla de fail2ban la borra, y hubo que reiniciar todo el servicio para recuperarla. En la nueva prueba, nuestra dirección queda bloqueada al primer intento.',
    'Cambiar el puerto SIP no protege casi nada: un escaneo de varios puertos tarda unos segundos más. No ejecutamos svcrash, que apunta al escáner de un tercero. Sin mandato, eso entra en el artículo 323-1 del Código Penal francés.',
  ],
  'gallery' => [
    'svmap reconoce el servidor FreePBX, svwar no encuentra ninguna extensión.',
    'fail2ban: 1592 fallos contados, una dirección bloqueada.',
    'Las tres extensiones de prueba creadas en FreePBX.',
    'Un teléfono SIP en llamada durante las pruebas.',
  ],
],

'openstack-scripte' => [
  'title' => 'Infraestructura OpenStack desplegada con scripts',
  'summary' => 'Scripts Bash que crean y eliminan, para un cliente, dos entornos de tres máquinas virtuales que se configuran solas al arrancar.',
  'period' => 'Semestre 5',
  'role' => 'Trabajo en pareja',
  'story' => [
    'El encargo: desplegar en el OpenStack del IUT la infraestructura de un cliente con un solo comando, y poder eliminarla igual de limpiamente. Hay dos entornos independientes, test y prod. Cada uno tiene un proxy, un servidor web y una base de datos en Debian 13.',
    'Cada entorno tiene su red privada y su router. Los accesos se reducen al mínimo: solo el proxy es accesible desde fuera, el servidor web solo acepta al proxy y la base de datos solo acepta al servidor web. En el primer arranque, cloud-init instala los programas y crea tres usuarios, cuyos permisos de administración cambian según la máquina y el entorno.',
    'Mi parte: el control de los datos introducidos y de la configuración, los nombres de los recursos, la red, las reglas de acceso, las plantillas cloud-init y el encadenamiento de los dos scripts. También gestioné el repositorio y las fusiones.',
    'El script se niega a arrancar si faltan las claves SSH o si el entorno ya existe. La eliminación puede repetirse sin errores. Lo rehicimos todo desde una copia nueva del repositorio. Usamos Claude para escribir y revisar parte del código, y el README lo dice.',
    'Los servicios están instalados, no configurados: PostgreSQL solo escucha en localhost y nginx muestra su página por defecto. Está escrito en los límites del README. En la misma asignatura desplegué una máquina en Azure de tres maneras: desde el portal, por línea de comandos y con una plantilla Bicep.',
  ],
  'gallery' => [
    'El script rechaza los datos incorrectos y explica por qué.',
    'Dos entornos idénticos, desplegados por el mismo script.',
  ],
],

'wifi-avance' => [
  'title' => 'Medidas de caudal Wi-Fi en dos puntos de acceso',
  'summary' => 'Distancia, tabique, ancho de canal y clientes simultáneos medidos en un Cisco Aironet 1142 y después en un UniFi AC Pro.',
  'period' => 'Semestre 5',
  'role' => 'En pareja',
  'story' => [
    'Tres sesiones para medir qué hace variar el caudal de una red Wi-Fi. Primero un Cisco Aironet 1142 autónomo, configurado por línea de comandos a través del puerto de consola. Después un Ubiquiti UniFi AC Pro, gestionado por un controlador instalado en mi ThinkPad.',
    'El método no cambia: una transferencia de 30 segundos con iperf y, en cada punto, la fuerza de la señal, el ruido alrededor y el ajuste de radio elegido por los aparatos. A 1 m en 5 GHz, la Cisco da unos 70 Mb/s para 144 Mb/s anunciados. La velocidad real ronda la mitad de la que se muestra.',
    'Un tabique de yeso hace perder de 9 a 12 dB de señal. Dos aparatos que emiten a la vez se reparten la velocidad, no la suman. Duplicar el ancho del canal, de 20 a 40 MHz, duplica la velocidad anunciada, pero en la práctica solo ganamos un 28 %.',
    'En la UniFi no hay ningún comando que teclear: el controlador reconoce el punto de acceso y le envía su configuración. Nuestro aparato de prueba anunciaba hasta 866 Mb/s con un canal de 80 MHz y nunca medimos más de 35 Mb/s. El límite estaba en otro lugar que el enlace de radio. No lo identificamos.',
    'En el informe enumeramos los fallos de nuestras medidas: un servidor distinto de una sesión a otra, una sola medida por punto y un estudio de las redes vecinas hecho demasiado tarde, cuando 31 redes ocupaban el aula. Si repitiera la práctica, empezaría por ese estudio para elegir un canal libre.',
  ],
  'gallery' => [
    'El punto de acceso UniFi, uno de los dos medidos.',
    'Velocidad y señal según la distancia al punto de acceso.',
    'La velocidad del PC cae cuando el iPhone emite al mismo tiempo.',
    'Velocidad negociada y medida, de 802.11b a 802.11n.',
  ],
],

'pbx-yeastar' => [
  'title' => 'Centralita Yeastar conectada a un trunk SIP',
  'summary' => 'Una centralita telefónica Yeastar montada en laboratorio y conectada a un operador (trunk SIP), con llamadas validadas en ambos sentidos.',
  'period' => 'Noviembre de 2026',
  'role' => 'Formación dual en AMGCOM',
  'story' => [
    'AMGCOM, donde hago mi formación en alternancia, instala telefonía y accesos a Internet. La empresa ya ofrece una centralita (PBX) y quiere saber si Yeastar puede completar su oferta. Mi tarea es montar una centralita de prueba y llegar hasta las llamadas reales.',
    'Instalé Yeastar P-Series Software Edition en una máquina virtual VMware. La centralita viene con una dirección fija que no encajaba con la red de la oficina. Adapté la red virtual de VMware a esa dirección en lugar de tocar la red de la empresa.',
    'Una vez activada la licencia de prueba, creé los números internos y conecté un teléfono por software (softphone), para probar sin tocar los teléfonos en servicio. La línea del operador no se conectaba: al guardar por primera vez, el campo del servidor había conservado un valor antiguo. También hay que declarar la dirección pública del sitio al operador. Si no, la línea se conecta, pero las llamadas salientes no pasan.',
    'Las llamadas entrantes y salientes funcionan. Falta comprobar el sonido en una llamada larga, probar la operadora automática, la cola de espera y el buzón de voz, y después redactar la comparación con la solución actual. Este trabajo es la base de mi memoria de alternancia.',
  ],
  'gallery' => [
    'El asistente de instalación, justo después de activar la licencia.',
    'Una llamada entrante en el teléfono por software. Los números están difuminados.',
    'El recorrido de una llamada, del softphone a la red telefónica.',
    'Las cinco extensiones creadas en el Yeastar.',
    'MicroSIP, registrado en la extensión 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Asegurar un sistema de información',
  'summary' => 'Dos cortafuegos que se relevan, cinco zonas separadas, un filtro web, certificados y una vigilancia central para proteger una tienda en línea.',
  'period' => 'Semestre 4',
  'role' => 'Equipo de tres',
  'story' => [
    'En un equipo de tres, montamos ocho máquinas virtuales para reforzar la infraestructura web de un vendedor de neumáticos.',
    'Dos cortafuegos OPNsense se relevan: si cae el primero, el segundo ocupa su lugar. La red está dividida en cinco zonas separadas (DMZ). Delante de los servidores web, un filtro ModSecurity bloquea los ataques habituales con las reglas de OWASP. Unos certificados identifican a los clientes y el Active Directory solo responde por conexión cifrada (LDAPS). Toda la administración pasa por un bastión con doble autenticación.',
    'Reuní la vigilancia en Wazuh. Cruza los registros de los cortafuegos, del filtro web y del servidor de archivos (SFTP), y avisa de cualquier cambio en los archivos vigilados.',
    'Aprendí a prever varias capas de defensa antes de elegir las herramientas.',
  ],
  'gallery' => [
    'Las reglas del cortafuegos para la zona de autenticación.',
    'Cinco máquinas vigiladas por Wazuh.',
    'Cinco DMZ separadas, detrás de dos cortafuegos redundantes.',
    'Los flujos autorizados y el envío de registros a Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Red segura multisitio',
  'summary' => 'Una sede y varias tiendas unidas por una VPN cifrada, acceso remoto con doble autenticación y navegación filtrada.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto en equipo',
  'story' => [
    'En equipo, conectamos una sede con sus tiendas por VPN, para una cadena que prevé abrir 90.',
    'La sede tiene un cortafuegos OPNsense, las tiendas un pfSense, y túneles IPsec cifrados en AES-256 los unen. Los empleados en desplazamiento se conectan por OpenVPN con doble autenticación. La navegación pasa por un filtro, el proxy Squid.',
    'Los túneles se negaban a establecerse entre OPNsense y pfSense. Leyendo los registros, vimos que los dos cortafuegos no se presentaban de la misma manera. Lo resolvimos imponiéndoles su dirección IP como identificador.',
    'Desde entonces, cuando una VPN no funciona, empiezo por leer sus registros.',
  ],
  'gallery' => [
    'El ajuste del cifrado del túnel en pfSense.',
    'La corrección en OPNsense: la dirección IP sirve de identificador.',
    'Un archivo de prueba antivirus, bloqueado por el filtro Squid.',
    'La sede, las dos tiendas y el acceso remoto.',
  ],
],

'retro-rf' => [
  'title' => 'Ingeniería inversa de un mando RF',
  'summary' => 'Capturar, entender y reproducir la señal de un mando a distancia de 433 MHz con una radio controlada por ordenador.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto en pareja',
  'story' => [
    'En pareja, con dos radios controladas por ordenador (ADALM-Pluto), capturé la señal de un mando a distancia de 433 MHz para entenderla y volver a emitirla.',
    'Tradujimos la señal a bits con Universal Radio Hacker para recuperar su estructura: una señal de inicio, la dirección del mando y después la orden. Luego la volvimos a emitir desde GNU Radio.',
    'La emisión solo funcionó al respetar el formato del componente, el protocolo EV1527: el LED del receptor se encendió. El código de este mando nunca cambia, así que, una vez captado, se puede repetir cuantas veces se quiera.',
  ],
  'gallery' => [
    'La señal del mando, a 433,92 MHz.',
    'La trama del botón D, demodulada en URH.',
    'La cadena de decodificación, en GNU Radio.',
    'La placa receptora y sus cuatro relés.',
  ],
],

'boite-lettres' => [
  'title' => 'Buzón conectado',
  'summary' => 'Un buzón con sensores Arduino, un servidor Java y una aplicación que intercambian mensajes en un formato propio.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto en equipo',
  'story' => [
    'Diseñé un buzón que avisa en cuanto llega el correo.',
    'Una placa Arduino Mega lee los sensores de apertura y de presencia de correo, y acciona una cerradura motorizada. Envía sus mensajes por cable a un servidor Java, que los guarda y mantiene el estado al día. Una aplicación Java lo muestra todo en directo y maneja la cerradura a distancia.',
    'La mayor parte del trabajo se centró en el lenguaje común de los tres programas: el formato de los mensajes, la gestión de errores y los diagramas UML. Aprendí a fijar las reglas de un intercambio antes de escribir el código.',
  ],
  'stack' => [4 => 'Enlace serie'],
  'gallery' => [
    'La pantalla del buzón cuando está vacío.',
    'La consola del servidor durante la demostración: la orden de apertura llega del teléfono.',
    'La arquitectura: el buzón, el servidor y la aplicación.',
    'El desbloqueo a distancia, mensaje a mensaje.',
    'La maqueta de la aplicación Android.',
    'El formato de los mensajes intercambiados.',
  ],
],

'pentest' => [
  'title' => 'Metodología de pruebas de intrusión',
  'summary' => 'Rastreo, inventario de los servicios y pruebas de contraseñas, en una red aislada.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto individual',
  'story' => [
    'Descubrí las pruebas de intrusión (pentest) con Kali Linux, en un entorno de pruebas aislado.',
    'Todo giraba en torno al método: definir el objetivo, rastrearlo, hacer la lista de los servicios visibles y luego intentar entrar probando contraseñas en cadena.',
    'Lo hice en paralelo a los proyectos de defensa y encontré los rastros de mis propios ataques en las alertas de la herramienta de vigilancia (SIEM). Haber hecho el ataque yo mismo me ayuda cuando paso al lado de la defensa.',
  ],
  'stack' => [1 => 'Reconocimiento'],
  'gallery' => [
    'Los pasos seguidos, de la preparación a la revisión de las alertas.',
  ],
],

'playlists' => [
  'title' => 'Gestor de listas de reproducción',
  'summary' => 'Una pequeña aplicación web en Python y MySQL que ordena canciones por género y genera listas de reproducción.',
  'period' => 'Semestre 2',
  'role' => 'Proyecto individual',
  'story' => [
    'Creé una aplicación web en Python para gestionar un catálogo de canciones y generar listas de reproducción por género. Los datos están en una base MySQL.',
    'Primero dibujé las tablas de la base y sus relaciones, y después escribí un script que crea la base e importa el catálogo desde un archivo CSV. En una máquina nueva basta con un solo comando.',
    'Me quedan dos reflejos: separar el acceso a los datos de la interfaz y escribir una documentación de instalación lo bastante clara para que otra persona lo reconstruya sin mí.',
  ],
  'gallery' => [
    'La página de estadísticas: 100 canciones, repartidas por género.',
    'Las cuatro tablas de la base y sus relaciones.',
  ],
],

'wifi-campus' => [
  'title' => 'Estudio Wi-Fi del campus',
  'summary' => 'Mediciones de señal, cálculos y mapa de la cobertura Wi-Fi del IUT.',
  'period' => 'Semestre 1',
  'role' => 'Proyecto en equipo',
  'story' => [
    'Medí enlaces reales, tanto de radio como de cable.',
    'En la parte de radio, encontré tres puntos de acceso ocultos y medí la fuerza de la señal (en dBm) detrás de distintos obstáculos. Después simulé la cobertura en UniFi Design Center, a partir de los planos de los edificios.',
    'Mis mediciones coincidían con el cálculo teórico a 5 GHz, salvo en una sala donde las interferencias falseaban el modelo. Me quedo con que una simulación se comprueba sobre el terreno. En la parte cableada, leí un enlace RS232 bit a bit con el osciloscopio.',
  ],
  'stack' => [2 => 'Balance de enlace'],
  'gallery' => [
    'La cobertura de un punto de acceso en la sala C008.',
    'El mismo estudio en la sala A003.',
  ],
],

'infra-entreprise' => [
  'title' => 'Infraestructura de red de empresa',
  'summary' => 'Una red de empresa dividida por departamentos, con el procedimiento para reconstruirla tras una avería.',
  'period' => 'Semestre 1',
  'role' => 'Proyecto individual',
  'story' => [
    'Monté en Cisco Packet Tracer la red completa de una pyme ficticia de diez puestos.',
    'Tiene cuatro redes separadas (VLAN), una por departamento, cada una con un rango de direcciones a su medida. Un enrutamiento 802.1Q lleva el tráfico de un departamento a otro, y las tomas de los puestos se activan sin espera (PortFast).',
    'También entregué un documento de recuperación tras una avería: un procedimiento paso a paso, con los comandos. Ese tipo de documento me lo han vuelto a pedir en casi todos los proyectos siguientes.',
  ],
  'stack' => [4 => 'Direccionamiento IP'],
  'gallery' => [
    'Cuatro VLAN, una por departamento.',
    'El plano de cableado: administración, marketing y atención al cliente.',
    'Las salas de desarrollo.',
  ],
],

'sites-clients' => [
  'title' => 'Sitios web para clientes',
  'summary' => 'Sitios diseñados y mantenidos para clientes, entre ellos el de RS Event\'s, empresa de pirotecnia y eventos.',
  'period' => 'Desde 2025',
  'role' => 'Diseño, desarrollo, mantenimiento',
  'story' => [
    'Diseño y desarrollo sitios web para clientes reales. El primero publicado es el de RS Event\'s, empresa de pirotecnia y eventos.',
    'El sitio presenta los servicios, la galería y los datos de contacto, y se adapta tanto al móvil como al ordenador.',
    'Después me encargo del mantenimiento diario: contenidos, imágenes, posicionamiento. Hay más sitios en curso.',
    'Aquí es el cliente quien valida el resultado, con sus propios plazos y peticiones de cambio.',
  ],
  'gallery' => [
    'La página de servicios del sitio.',
    'La página de inicio en un teléfono.',
  ],
],

'homelab' => [
  'title' => 'Homelab: IA local en un Dell Optiplex',
  'summary' => 'Un Dell Optiplex con Debian 13 que ejecuta modelos de lenguaje, Wikipedia sin conexión y mis herramientas de laboratorio. Solo es accesible por Tailscale.',
  'period' => 'Desde diciembre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'El punto de partida es un Dell Optiplex 7040: un Core i5-6500, 8 GB de RAM en un solo módulo, un SSD de 256 GB y ninguna tarjeta gráfica. Quería saber qué IA local puede funcionar en una máquina así.',
    'El servidor funciona con Debian 13. El cortafuegos rechaza todas las conexiones entrantes, salvo las de Tailscale, mi red privada, y un acceso SSH de emergencia desde casa. Ningún servicio está expuesto en Internet.',
    'Ollama carga un solo modelo a la vez y lo quita de la memoria a los cinco minutos; si no, se llena enseguida. Cronometré cuatro modelos comprimidos (formato Q4). Un modelo de 3000 millones de parámetros escribe de 7,5 a 7,9 tokens, trozos de palabras, por segundo. Uno de 7000 millones baja a 3,5. Hablo con ellos desde Open WebUI. Kiwix me da la Wikipedia en francés sin conexión, un archivo de 55 GB.',
    'Varias cosas se atascaron. Los modelos no se descargaban por un tipo de dirección de red (NAT64) que Ollama rechaza: los bajé directamente, comprobando que cada archivo estuviera intacto. Sin tarjeta gráfica, una imagen generada tardaba 24 segundos con un resultado insuficiente, así que desinstalé la herramienta. Una herramienta de búsqueda de información pública (OSINT) dejó de responder cuando cerró su proveedor de IA remoto. La reconecté al Ollama local, con una regla del cortafuegos limitada a su red.',
    'Un panel hecho en casa muestra el estado de cada servicio y un historial de la memoria, el procesador y el disco. Las herramientas de pruebas de intrusión nunca arrancan solas: las lanzo a mano, contra mis propias máquinas. Con 8 GB de memoria, cada servicio añadido le quita sitio a otro. Por eso anoto cada cambio con el comando que lo deshace.',
  ],
  'gallery' => [
    'Mi panel: memoria, procesador, disco y el espacio que ocupa cada herramienta.',
    'Los servicios de la máquina y las velocidades medidas.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, bot que vigila anuncios de segunda mano',
  'summary' => 'Un bot que vigila Vinted, eBay y Leboncoin, puntúa cada anuncio sobre 100 y avisa por Discord, iPhone y correo.',
  'period' => 'Desde octubre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'Buscaba material de segunda mano sin pasar las tardes en las webs de anuncios. Antes de escribir una línea, probé cada sitio en directo. La antigua puerta de entrada de Vinted para los programas (su API) ya no responde, lo que rompe la mayoría de los proyectos existentes. Leboncoin muestra un captcha desde la primera petición.',
    'Así que escribí mi bot en lugar de reutilizar uno. Pasa por la API interna de Vinted y por la API oficial de eBay. Con Leboncoin no esquivo nada: el bot lee en mi correo las alertas oficiales del sitio.',
    'Los proyectos existentes reaccionan a palabras clave. Yo quería una opinión sobre el precio. El bot compara el anuncio con el precio mediano del mismo modelo, calculado con los anuncios ya vistos. Si es más de un 60 % más barato, la nota baja: un anuncio demasiado bueno suele ser una estafa y no una ganga. También cuentan la nota del vendedor, la descripción, las fotos y la antigüedad del anuncio.',
    'El bot funciona sin parar en mi VPS, un servidor alquilado. Me avisa por tres canales según la nota: Discord a partir de 55, una notificación en el iPhone a partir de 70 y un correo a partir de 85. Avisa, no compra nada.',
    'Los límites están escritos en el README. La API de Vinted puede cambiar sin avisar, así que el bot anota el error en lugar de hacer como si no hubiera anuncios. Basta una errata para engañar a las listas de palabras clave: durante las pruebas, un anuncio de material bloqueado se coló por una letra de más.',
  ],
  'gallery' => [
    'La nota que da el bot a tres anuncios de ejemplo, con los motivos.',
    'El recorrido de un anuncio, de la fuente a la alerta.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: publicidad eliminada y pantalla de inicio modificada',
  'summary' => 'Una TV Android 11 libre de publicidad, sin desbloquearla, con una pantalla de inicio de código abierto que amplié en Java.',
  'period' => 'Diciembre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'La TV familiar, una Continental Edison 4K con Android 11, mostraba publicidad y recomendaciones desde el inicio. Mis condiciones: no desbloquearla (sin root), no reemplazar su sistema, poder deshacerlo todo y no romper nada de lo que usa la familia.',
    'Partí de CleanYourTV, un proyecto de código abierto (licencia MIT) que controla la TV por Wi-Fi con ADB, la herramienta de diagnóstico de Android. El código base no es mío. Las aplicaciones molestas se desactivan, nunca se desinstalan: ocho en total, con una copia de seguridad antes del primer cambio y un script para volver atrás.',
    'Un incidente me frenó. La TV volvía a una pantalla de inicio de emergencia y el script lo deshacía todo. La causa: el Wi-Fi lo había guardado la aplicación que yo quería desactivar. Desactivarla habría cortado el Wi-Fi y, con él, mi acceso a la TV. Hice que la TV olvidara la red y volví a introducirla, para que ya no dependiera de esa aplicación. Tras comprobarlo, seguí adelante.',
    'Lo que añadí a la pantalla de inicio, en Java: una galería de fondos con vista previa, un color de texto que se adapta al brillo del fondo y un reproductor de vídeo en bucle. La aplicación no pide ningún acceso a la red y pesa menos de 640 KB. Para compartir pantalla desde Windows, leí el código publicado y los permisos de cada candidata, y descarté las que no estaban probadas.',
    'Al final, el acceso de diagnóstico queda cortado y un script comprueba que su puerta de entrada (el puerto 5555) está cerrada. Abierto en la red, habría anulado todo lo demás.',
  ],
  'gallery' => [
    'Antes: el inicio de Google TV y sus contenidos destacados.',
    'Antes: filas de recomendaciones bajo el inicio.',
    'Después: solo la hora, los ajustes y las aplicaciones.',
    'La galería de fondos que añadí, con vista previa.',
    'El vídeo en bucle, a pantalla completa.',
  ],
],

'iptv-recyclage' => [
  'title' => 'Auditoría de un descodificador IPTV fuera de servicio',
  'summary' => 'Una caja Android que es mía, probada en mi red y luego desmontada: una carpeta compartida abierta a todos y Linux a la espera de un adaptador.',
  'period' => 'Desde octubre de 2026',
  'role' => 'Proyecto personal, material propio',
  'story' => [
    'Había en casa un descodificador IPTV con la suscripción caducada. Arranca y se conecta al Wi-Fi, pero su aplicación ya no alcanza su portal. Es material mío, probado en mi propia red. Lo convertí en un ejercicio.',
    'Un análisis completo de la red (nmap) solo muestra dos puertos abiertos, los del intercambio de archivos. Detrás, un Samba de 2011 (3.5.11), limitado a una versión antigua del protocolo (SMBv1), sin firma y con acceso de invitado. Creé una carpeta en el almacenamiento sin dar ninguna contraseña. Así que cualquier aparato de la red local puede leer y escribir en él.',
    'Intenté instalar una aplicación dejándola en esa carpeta compartida. El archivo llega, pero el sistema de la caja no ofrece ninguna forma de instalarlo: ni acceso de diagnóstico, ni opciones de desarrollador. Así que abrí la caja. El procesador es un HiSilicon Hi3798M V100, con 4 GB de memoria interna.',
    'Instalar Linux en ella es posible sobre el papel. No existe una versión lista para usar y una protección de arranque puede bloquearlo todo. Para saberlo hay que leer los mensajes que la caja envía por su puerto serie al arrancar: espero el adaptador USB que lo permite. Mientras tanto, redacté la lista de lo que el fabricante debería haber corregido en la carpeta compartida.',
  ],
  'gallery' => [
    'Lo que encontró la auditoría y los próximos pasos.',
  ],
],

'ccna-trainer' => [
  'title' => 'CCNA1 Trainer, mi herramienta para repasar el CCNA 1',
  'summary' => 'Un juego de repaso generado a partir de mis apuntes: 539 preguntas tipo test, un terminal Cisco simulado y ejercicios de subredes, sin instalar nada.',
  'period' => 'Septiembre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'Tenía que repasar el CCNA 1 para septiembre y mis apuntes estaban guardados en mi bóveda de Obsidian. Releer no me bastaba, necesitaba preguntas.',
    'Construí un juego de entrenamiento a partir de esos apuntes: 539 preguntas tipo test, los seis puntos de control, un examen de prueba, fichas, ejercicios prácticos, un terminal Cisco simulado, cálculos de subredes e IPv6 y tres minijuegos en 3D. Unas tarjetas de memoria (método Leitner) hacen volver los conceptos a intervalos.',
    'Todo cabe en un único archivo HTML que se abre en el navegador, sin instalar nada. Se sincroniza con la bóveda, así que está en mis dos equipos. El progreso, en cambio, vive en el navegador y no sigue al archivo. Añadí una exportación y una importación en JSON para trasladarlo.',
    'Queda un límite: regenerar el juego tras modificar los apuntes requiere Python y una carpeta de trabajo aparte. El archivo final funciona por sí solo.',
  ],
  'gallery' => [
    'El terminal Cisco simulado y sus objetivos.',
    'Un minijuego 3D: dividir un bloque de direcciones.',
  ],
],

't-dongle-s3' => [
  'title' => 'LilyGO T-Dongle S3: demostraciones BadUSB',
  'summary' => 'Una memoria USB programable para mostrar el peligro de las memorias falsas (BadUSB), controlada desde una página web.',
  'period' => 'Desde noviembre de 2026',
  'role' => 'Proyecto personal, uso didáctico',
  'story' => [
    'El T-Dongle S3 de LilyGO es una memoria USB construida en torno a un chip ESP32-S3, con una pequeña pantalla, un LED y un lector microSD. Puede hacerse pasar por un teclado ante el ordenador: es el principio de un BadUSB.',
    'Lo uso para demostraciones de concienciación con FleaByte, un software libre. Se controla desde una página web, sin Internet, con scripts de tecleo (DuckyScript) y un teclado configurado en AZERTY. El script de demostración abre el bloc de notas y escribe un mensaje, nada destructivo.',
    'Cada prueba se hace en mi propia máquina o con autorización por escrito (Código Penal francés, artículos 323-1 y siguientes).',
    'Bastan unos segundos ante un equipo desbloqueado. Eso es lo que enseña la demostración, y por eso se bloquea la sesión en cuanto uno se aleja.',
  ],
  'gallery' => [
    'La demostración: bloquear la sesión basta para detenerla.',
  ],
],

'modding-consoles' => [
  'title' => 'Modding de PS Vita y PS4',
  'summary' => 'Después de la Switch Lite, dos consolas más en el banco de trabajo.',
  'period' => 'En curso',
  'role' => 'Proyecto personal',
  'story' => [
    'Después del modchip de la Switch Lite, trabajo en una PS Vita y una PS4.',
    'En la PS4 me apoyo en GoldHEN, una herramienta de código abierto que permite ejecutar aplicaciones caseras. Su repositorio está enlazado más abajo. El trabajo está en curso: detallaré aquí el material y el método cuando termine.',
  ],
  'gallery' => [
    'En qué punto está cada consola.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip en una Switch Lite',
  'summary' => 'Un chip RP2040 soldado a mano en una Switch Lite, una copia de la memoria y un segundo sistema, separado, para las pruebas.',
  'role' => 'Proyecto personal',
  'story' => [
    'Instalé un chip de modificación (un modchip) en una Switch Lite, enteramente a mano.',
    'La placa PicoFly está construida en torno a un chip RP2040. Se conecta al procesador con hilos de 0,1 mm, finos como un cabello. Los puntos que hay que soldar miden menos de un milímetro y basta una sola soldadura mala para que la consola no arranque.',
    'Compré la placa PicoFly RP2040 en AliExpress.',
    'Con el chip ya en marcha, hice una copia completa de la memoria de la consola y guardé sus claves. Después instalé en una tarjeta SD un segundo sistema, separado del primero (una emuMMC, con Atmosphère). El sistema original queda intacto y todas mis pruebas se hacen en el otro.',
    'Aprendí a soldar piezas diminutas con microscopio. También me quedo con una regla: lo que haga en el sistema modificado nunca debe tocar el sistema original.',
  ],
  'stack' => [2 => 'Microsoldadura'],
  'gallery' => [
    'Una Switch abierta, para situar las piezas (no es mi consola). Fotos: PantheraLeo1359531 y Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'El chip RP2040 de cerca. Foto: Phiarc, Wikimedia Commons, CC BY-SA 4.0.',
    'Las pruebas se hacen en una copia, el sistema original queda intacto.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak de un iPhone 7',
  'summary' => 'El jailbreak de un iPhone 7 con Dopamine, sin tocar su sistema, y lo que sustituyó a Cydia.',
  'role' => 'Proyecto personal',
  'story' => [
    'Hice el jailbreak de un viejo iPhone 7, es decir, quité los límites impuestos por Apple, con Dopamine, una herramienta de código abierto publicada por opa334.',
    'Dopamine no modifica el sistema del iPhone: instala sus archivos aparte (se habla de jailbreak rootless). Tras cada reinicio hay que volver a lanzarlo desde su aplicación. Es compatible con el iPhone 7 (chip A10) con iOS 15, la última versión principal que recibió este teléfono.',
    'Durante años, Cydia, la aplicación de Jay Freeman (saurik), fue la tienda de las modificaciones del iPhone, los tweaks. Los jailbreaks rootless usan Sileo o Zebra, que los instalan desde catálogos en línea.',
    'Vi cómo se protege iOS: cada aplicación está encerrada en su espacio, el código debe estar firmado y la parte del sistema está sellada. Por eso un jailbreak reciente evita escribir en ella.',
  ],
  'stack' => [3 => 'Jailbreak rootless'],
  'links' => [1 => 'Sitio oficial de Dopamine', 2 => 'Cydia, de saurik'],
  'gallery' => [
    'Un jailbreak rootless deja el sistema intacto.',
  ],
],

'jellyfin' => [
  'title' => 'Servidor Jellyfin',
  'summary' => 'Un PC viejo convertido en servidor de películas y series para la familia, accesible a distancia por una conexión cifrada.',
  'role' => 'Proyecto personal',
  'story' => [
    'Reciclé un PC viejo como servidor multimedia doméstico, sobre todo para dejar de pagar suscripciones.',
    'Jellyfin funciona con Linux. Delante, Nginx recibe las conexiones de fuera y las cifra con HTTPS. El PC convierte los vídeos sobre la marcha, con aceleración por hardware, para adaptarlos a la conexión. Cada miembro de la familia tiene su cuenta.',
    'Aprendí a hacer accesible desde fuera un servicio alojado en casa, colocando delante un servidor intermediario (un proxy inverso).',
  ],
  'gallery' => [
    'El servidor, en casa y desde fuera.',
  ],
],

'nvr' => [
  'title' => 'Grabador de vídeo doméstico',
  'summary' => 'Un grabador instalado en casa para mis cámaras TAPO, consultable a distancia por VPN.',
  'role' => 'Proyecto personal',
  'story' => [
    'Convertí otro PC viejo en grabador de vídeo para mis cámaras.',
    'Las cámaras TP-Link TAPO envían su imagen a un PC con Linux Mint (flujo RTSP). Unos scripts Bash graban sin parar y sustituyen los archivos más antiguos para no llenar el disco. Todo se queda en casa, nunca en una nube.',
    'Consulto las cámaras por VPN, sin abrir ningún puerto en mi router, y mantengo el control de todo el conjunto.',
  ],
  'gallery' => [
    'La grabación y la consulta por VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Renovación de un ThinkPad T480s',
  'summary' => 'Un portátil de segunda mano renovado, con Linux o Windows a elegir al encenderlo.',
  'role' => 'Proyecto personal',
  'story' => [
    'Compré un ThinkPad T480s de segunda mano y lo reconstruí yo mismo.',
    'Lo desmonté por completo, amplié la memoria a 16 GB, monté un SSD de 512 GB y cambié la batería interna. Después instalé Linux Mint y Windows 11 uno junto al otro: elijo al arrancar.',
    'Es mi equipo de uso diario. Desde entonces, elijo y cambio yo mismo los componentes.',
  ],
  'gallery' => [
    'Las piezas cambiadas y los dos sistemas instalados.',
  ],
],

'ce-site' => [
  'title' => 'La creación de este sitio',
  'summary' => 'Un portfolio en PHP en seis idiomas, con un escritorio al estilo macOS, una pantalla de inicio al estilo iOS y mi espacio privado.',
  'period' => 'Desde 2025',
  'role' => 'Proyecto personal',
  'story' => [
    'Escribí este sitio en PHP, sin framework, es decir, sin una base ya hecha: los archivos van tal cual a IONOS, mi alojamiento. Existe en seis idiomas, y un script rechaza la publicación mientras falte una traducción.',
    'La página de inicio es un escritorio al estilo macOS: barra de menús, Dock con ampliación y ventanas que se arrastran y se minimizan con el efecto genio. En el móvil se convierte en una pantalla de inicio de iOS de dos páginas, con la búsqueda al deslizar hacia abajo y el selector de apps al deslizar hacia arriba. Todo está escrito en JavaScript nativo; solo el globo de proyectos usa three.js, y el sitio clásico conserva GSAP para sus animaciones.',
    'Detrás de «Espacio privado» hay un panel protegido por contraseña: recordatorios, una agenda sincronizada con el horario del IUT, notas, seguimiento de ofertas de alternancia y un lector de mi bóveda Obsidian conectado a GitHub.',
    'En seguridad, el navegador solo ejecuta los scripts que he autorizado (CSP), la conexión siempre está cifrada (HSTS), un control antirrobot protege el formulario (Cloudflare Turnstile) y ningún secreto llega al navegador. El código de la parte pública está en GitHub, sin los archivos de configuración ni el espacio privado.',
    'Lo uso todos los días y sigo mejorándolo.',
  ],
  'gallery' => [
    'La versión de escritorio, en un ordenador.',
    'La misma versión, en un teléfono.',
    'La app de fichas cíber.',
    'El sitio clásico.',
  ],
],

'badusb-arduino' => [
  'title' => 'BadUSB con Arduino',
  'summary' => 'Un Arduino disfrazado de teclado, para mostrar el peligro de una memoria USB desconocida.',
  'role' => 'Taller de concienciación',
  'story' => [
    'Fue mi primer intento sobre el tema, antes del T-Dongle S3. Lo monté en un entorno de pruebas aislado, para una práctica de concienciación.',
    'La placa se hace pasar por un teclado y escribe sola un texto preparado en cuanto se conecta. Nunca se ha usado fuera de mi propia máquina.',
    'Quería mostrar por qué nunca hay que conectar una memoria USB encontrada. El trabajo trataba tanto del ataque como de la forma de explicar el riesgo.',
  ],
  'stack' => [2 => 'Concienciación'],
  'gallery' => [
    'El ordenador confía en lo que se presenta como un teclado.',
  ],
],

'app-bien-etre' => [
  'title' => 'App de bienestar',
  'summary' => 'Una app Android sin código que reúne meditación, diario y seguimiento de hábitos.',
  'role' => 'Proyecto personal',
  'story' => [
    'Diseñé una app Android sin código en torno a tres usos: meditación guiada, un diario y seguimiento de hábitos con estadísticas.',
    'Cuidé sobre todo la interfaz, en Material Design, y las notificaciones diarias, para que la app dé ganas de volver.',
    'Puse el uso diario por delante del número de funciones.',
  ],
  'gallery' => [
    'Los tres usos de la aplicación.',
  ],
],

];
