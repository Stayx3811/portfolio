<?php
/* Projets en espagnol. Remplace la case anglaise des paires [fr, en] de
   data/projects.php (voir partials/bootstrap.php). Un champ absent garde
   l'anglais : c'est voulu pour les periodes chiffrees et les noms de domaine. */
if (!defined('PORTFOLIO')) { http_response_code(404); exit; }

return [

'aura' => [
  'title' => 'AURA, sonda de detección de red y Wi-Fi',
  'summary' => 'Una sonda que detecta los equipos desconocidos cruzando la red cableada y el Wi-Fi de 2,4 GHz, sin agente en las máquinas.',
  'role' => 'Jefe de proyecto, equipo de cuatro',
  'story' => [
    'Para proteger una red hay que saber qué hay conectado en este momento. Las herramientas de inventario clásicas solo ven el parque declarado, porque dependen de un agente. Un equipo pirata no lleva ninguno.',
    'AURA parte de NetAlertX, que ve las máquinas que llegan a la red cableada, y añade lo que le falta: escuchar el Wi-Fi con una sonda Kismet en una Raspberry Pi, cruzar las dos fuentes, cartografiar el sitio y lanzar alertas.',
    'El proyecto gira en torno a cuatro escenarios de demostración: un equipo desconocido que se conecta, un punto de acceso Wi-Fi pirata rastreado hasta su puerto de switch por SNMP, un punto de acceso móvil que deja pasar tráfico por fuera del cortafuegos y un switch no declarado que muestra varias direcciones MAC detrás de un solo puerto.',
    'Dirijo el equipo y desarrollo el panel de supervisión: una API FastAPI, una base SQLite, topología, cronología, cuentas y registro de conexiones. Desde la versión 3.1, cinco inicios de sesión fallidos seguidos abren un incidente para los administradores.',
    'Dirigir a cuatro personas durante un año me enseña tanto como el código: repartir el trabajo en lotes, llevar un registro de cambios, probar antes de fusionar (más de 200 pruebas automáticas por ahora) y presentar el trabajo ante un tribunal.',
  ],
  'links' => [0 => 'Sitio del proyecto'],
],

'kifaitoo-windows' => [
  'title' => 'Red Windows en dos sedes',
  'summary' => 'Un dominio Active Directory repartido en dos edificios, con DNS y DHCP redundantes.',
  'period' => 'Semestre 5',
  'role' => 'Proyecto de SAÉ',
  'story' => [
    'La empresa ficticia Kifaitoo ocupa dos edificios, Barnave y Alpes. Dividí el direccionamiento con VLSM, una subred por departamento, y uní las dos sedes con dos routers Windows y rutas estáticas.',
    'Dos controladores de dominio Windows Server 2025 se encargan del directorio y del DNS. El DHCP se reparte al 50/50 entre los dos servidores: si uno cae, el otro asume todo el servicio. Los sitios de Active Directory dirigen cada equipo al controlador de su edificio.',
    'Los permisos de las carpetas siguen el método AGDLP y cada usuario solo ve las carpetas a las que tiene acceso. Dos directivas de grupo limitan el panel de control y la papelera de reciclaje.',
    'El refuerzo de la seguridad no formaba parte del encargo: el firewall de Windows está desactivado en los servidores y los routers. En producción habría que abrir solo los puertos necesarios (DNS, DHCP, Kerberos, LDAP, SMB).',
  ],
  'gallery' => [
    'Los dos edificios, sus servicios y los servidores que se replican.',
  ],
],

'infra-virtualisee' => [
  'title' => 'Infraestructura web virtualizada',
  'summary' => 'Cuatro máquinas virtuales Debian en XCP-ng: pasarela, WordPress, Nextcloud y servidor de copias de seguridad.',
  'period' => 'Semestre 5',
  'role' => 'Proyecto individual',
  'story' => [
    'Desplegué cuatro máquinas virtuales Debian en la nube XCP-ng del IUT: una pasarela que hace de cortafuegos y proxy inverso, un WordPress, un Nextcloud y un servidor de copias de seguridad.',
    'La pasarela enruta entre la WAN y la red interna con NAT mediante nftables. Corté a propósito el acceso directo a Internet de las máquinas internas y las administro con un salto SSH por clave.',
    'La configuración de red se rompía en cada reinicio por un conflicto entre ifupdown y NetworkManager. Desde entonces dejo un solo gestor de red por máquina.',
  ],
  'gallery' => [
    'Solo una máquina está expuesta, las demás quedan en la red interna.',
  ],
],

'infra-acme' => [
  'title' => 'ACME.inc: dos sedes Windows en Proxmox',
  'summary' => 'Diez máquinas virtuales en un solo Proxmox: una sede central y una filial unidas por un túnel IPsec, Active Directory en Server Core, carpetas DFS y un bastión de administración.',
  'period' => 'Semestre 5',
  'role' => 'Trabajo en pareja',
  'story' => [
    'El encargo era montar el sistema de información de una empresa ficticia, ACME.inc, con una sede central y una filial. Todo cabe en un único host Proxmox 9.2, diez máquinas virtuales en total. Lo hice en pareja.',
    'Cada sede tiene su pfSense y sus VLAN. Los dos cortafuegos están unidos por un túnel IPsec IKEv2 con una interfaz VTI, y el filtrado se hace por interfaz. Los dos controladores de dominio son Windows Server Core: no hay escritorio, se administran con PowerShell desde un bastión, por WinRM.',
    'Las carpetas compartidas se publican en un espacio de nombres DFS y se replican entre las dos sedes. Los permisos siguen el método AGDLP. Los comprobamos con cuatro cuentas de prueba, desde un equipo de la sede y otro de la filial: cada una tiene exactamente los accesos previstos. A eso se suman las GPO, LAPS para la cuenta de administrador local, la firma SMB obligatoria, la recogida de los registros de seguridad, un trabajo de Veeam que copia el servidor de archivos y un resumen de refuerzo basado en las guías de la ANSSI.',
    'Varias cosas se atascaron. Windows se había instalado en el disco equivocado, que hubo que ampliar y volver a particionar con diskpart. La escritura automática en la consola noVNC perdía las mayúsculas con teclado AZERTY, así que tecleamos los comandos a mano. El bastión no arrancaba hasta que corregimos el ajuste de CPU de la máquina virtual.',
    'Estado a 11 de diciembre, día de la demostración: los dos controladores se replican y las carpetas son accesibles desde ambos lados del túnel. Quedan tres puntos abiertos: la segunda raíz DFS (el RPC dinámico está bloqueado entre las sedes), las herramientas RSAT en el bastión por falta de acceso a Internet y las instantáneas de las máquinas. Escribí un plan de pruebas máquina por máquina, con el resultado esperado de cada comando. Lo seguimos durante la demostración.',
  ],
  'gallery' => [
    'La sede y la filial, unidas por un túnel IPsec.',
  ],
],

'durcissement-linux' => [
  'title' => 'Bastionado de servidores Debian',
  'summary' => 'Cuatro prácticas con máquinas Debian: GRUB, volumen cifrado con LUKS, SSH, cortafuegos nftables, port knocking, PKI y AppArmor.',
  'period' => 'Semestre 5',
  'role' => 'Prácticas',
  'story' => [
    'Cuatro sesiones con la misma idea: partir de servidores Debian instalados por defecto y cerrar las puertas una a una. Todo corre en VirtualBox, con un proxy inverso, un servidor web, un servidor de copias y un bastión.',
    'Primero el arranque y el disco: una contraseña en GRUB, volúmenes LVM y después /var trasladado a un volumen cifrado con LUKS. Luego las cuentas: política de contraseñas, sudo delegado, SFTP encerrado en un chroot, límites de recursos y un segundo factor TOTP en SSH.',
    'En la red, el cortafuegos nftables descarta sin responder lo que llega de fuera. Los puertos SSH permanecen cerrados y solo se abren tras una secuencia de port knocking. Después encontré esa secuencia en una captura de tcpdump: viaja en claro. El port knocking oculta el servicio, no lo autentica, así que la clave SSH sigue siendo obligatoria detrás.',
    'La última sesión centraliza los registros con rsyslog, monta una PKI OpenSSL de dos niveles con revocación y confina Apache con AppArmor. El perfil de Apache que esperaba el enunciado no existía en mi Debian. Lo escribí a mano.',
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
  'summary' => 'Equipos Linux y Windows vigilados con Nagios y el agente NCPA, y después un switch Cisco vigilado por SNMP con una alerta por trap.',
  'period' => 'Semestre 5',
  'role' => 'Prácticas',
  'story' => [
    'Primera práctica: un Nagios Core en Debian 13 debe vigilar un cliente Linux, un cliente Windows, la pasarela y el DNS y el DHCP del aula. La plantilla de host que nos dieron estaba incompleta. Los equipos seguían en gris hasta que añadí el comando de comprobación.',
    'El DNS y el DHCP se prueban por su servicio, no con un ping. El comando check_dns no existía, así que lo declaré. El cliente Windows bloqueaba el ping: su estado pasa por el agente NCPA, que también informa de CPU, memoria y disco. Al final, Nagios vigila 8 equipos y 15 servicios, con un mapa de la red.',
    'Segunda práctica: Centreon y un switch Cisco 2960 consultado por SNMP v2c, con un servicio por interfaz. Añadí una supervisión pasiva. Cuando alguien consulta el switch con una comunidad incorrecta, este envía un trap, el servicio pasa a crítico y el registro da la dirección del emisor.',
    'Dos averías me llevaron tiempo. La máquina de Centreon dejó de recibir dirección al conectarla detrás del switch: le puse una IP fija. Las comprobaciones dejaron de ejecutarse tras un desfase de reloj de una hora: hubo que reiniciar los servicios.',
    'En Wireshark, la comunidad SNMP v2c se lee en claro. En producción hace falta SNMPv3 con autenticación y cifrado, y una lista de direcciones autorizadas. El panel y las notificaciones por correo eran opcionales y no los hice.',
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
  'summary' => 'Reconocimiento, enumeración y descifrado de contraseñas SIP sobre un FreePBX de prácticas, y después refuerzo y nueva prueba. Todo en una red aislada.',
  'period' => 'Semestre 5',
  'role' => 'En pareja',
  'story' => [
    'La práctica nos pone en el papel de auditores: una empresa ficticia hace probar su FreePBX 17. Todo ocurre en un entorno de prácticas aislado, sin salida a Internet, con una máquina atacante y una máquina objetivo. Habíamos montado ese FreePBX en la práctica anterior: extensiones, buzón de voz, operadora automática y cifrado SRTP.',
    'El reconocimiento encuentra el servidor en segundos, versión incluida, por la cabecera User-Agent. La enumeración de extensiones no da nada. Asterisk 22 solo usa PJSIP, que responde lo mismo para una extensión existente y para una desconocida. El enunciado apuntaba al antiguo chan_sip, así que documentamos por qué falla el ataque.',
    'Las contraseñas por defecto eran sólidas y fail2ban ya estaba activo. Para la demostración debilitamos a propósito una cuenta de prueba. Su secreto de cuatro cifras cae enseguida, y una palabra de diccionario cae al primer intento. Con esa cuenta, un softphone se registra y llama a otra extensión. El secreto aleatorio de 32 caracteres resistió nuestras tres técnicas.',
    'En defensa: secretos fuertes en todas partes, llamadas anónimas desactivadas, fail2ban de nuevo activo. No esperábamos que parar la jaula de fail2ban la borrara: hubo que reiniciar todo el servicio para recuperarla. En la nueva prueba, nuestra dirección queda bloqueada al primer intento.',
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
  'summary' => 'Scripts Bash que crean y eliminan, para un cliente, dos entornos de tres máquinas virtuales configuradas con cloud-init.',
  'period' => 'Semestre 5',
  'role' => 'Trabajo en pareja',
  'story' => [
    'El encargo: desplegar en el OpenStack del IUT la infraestructura de un cliente con un solo comando, y poder eliminarla igual de limpiamente. Hay dos entornos independientes, test y prod. Cada uno tiene un proxy, un servidor web y una base de datos en Debian 13.',
    'Cada entorno tiene su red privada y su router. Los grupos de seguridad aplican el mínimo privilegio: solo el proxy es accesible desde fuera, el servidor web solo acepta al proxy y la base de datos solo acepta PostgreSQL desde el servidor web. cloud-init instala los paquetes y crea tres usuarios cuyos derechos sudo cambian según la máquina y el entorno.',
    'Mi parte: la validación de los argumentos y de la configuración, los nombres de los recursos, la red, los grupos de seguridad, las plantillas cloud-init y la orquestación de los dos scripts. También llevé el repositorio y las fusiones.',
    'El script se niega a arrancar si faltan las claves SSH o si el entorno ya existe. El borrado se puede relanzar sin error. Lo repetimos todo desde un clon limpio del repositorio. Usamos Claude para escribir y revisar parte del código, y el README lo dice.',
    'Los servicios están instalados, no configurados: PostgreSQL solo escucha en localhost y nginx muestra su página por defecto. Está escrito en los límites del README. En la misma asignatura desplegué una máquina en Azure de tres maneras: desde el portal, por línea de comandos y con una plantilla Bicep.',
  ],
  'gallery' => [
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
    'El protocolo no cambia: un flujo TCP de 30 segundos con iperf y, en cada punto, la señal, la relación señal/ruido y la modulación negociada. A 1 m en 5 GHz, el Cisco da unos 70 Mb/s para 144 Mb/s negociados. El caudal útil ronda la mitad de la velocidad mostrada.',
    'Un tabique de pladur cuesta de 9 a 12 dB. Dos clientes que emiten a la vez se reparten el caudal, no lo suman. Pasar de 20 a 40 MHz duplica la velocidad negociada, pero en la práctica solo ganamos un 28 %.',
    'En el UniFi no hay ningún comando que teclear: el controlador adopta el punto de acceso y le envía su configuración. Nuestro cliente negociaba hasta 866 Mb/s en 80 MHz, y nunca medimos más de 35 Mb/s. El límite estaba en otro sitio, no en el enlace de radio. No lo identificamos.',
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
  'summary' => 'Una centralita Yeastar montada en laboratorio y conectada a un trunk SIP de operador, con llamadas validadas en los dos sentidos.',
  'period' => 'Noviembre de 2026',
  'role' => 'Formación dual en AMGCOM',
  'story' => [
    'AMGCOM, donde hago la formación dual, instala telefonía y accesos a Internet. La empresa ya despliega una solución de centralita y quiere saber si Yeastar puede completar su oferta. Me toca montar una centralita de prueba y llegar hasta las llamadas reales.',
    'Instalé Yeastar P-Series Software Edition en una máquina virtual VMware. La centralita llega con una dirección fija que no coincidía con la red de la oficina. Ajusté la red NAT de VMware a su plan de direcciones en lugar de tocar la red de la empresa.',
    'Con la licencia de prueba activada, creé las extensiones y registré un softphone para probar sin tocar los teléfonos en servicio. El trunk SIP del operador no se registraba: en el primer guardado, el campo del servidor había conservado un valor antiguo. También hay que declarar la dirección pública del sitio ante el operador. Si no, el trunk se registra pero las llamadas salientes no pasan.',
    'Las llamadas entrantes y salientes funcionan, a pesar del NAT. Falta comprobar el audio en una llamada larga, probar la operadora automática, la cola y el buzón de voz, y redactar la comparación con la solución actual. Este trabajo es la base de mi memoria de formación dual.',
  ],
  'gallery' => [
    'El recorrido de una llamada, del softphone a la red telefónica.',
    'Las cinco extensiones creadas en el Yeastar.',
    'MicroSIP, registrado en la extensión 1000.',
  ],
],

'securiser-si' => [
  'title' => 'Asegurar un sistema de información',
  'summary' => 'Clúster de cortafuegos redundante, cinco DMZ, WAF, PKI y SIEM en una infraestructura de comercio electrónico.',
  'period' => 'Semestre 4',
  'role' => 'Equipo de tres',
  'story' => [
    'En un equipo de tres, montamos ocho máquinas virtuales para reforzar la infraestructura web de un vendedor de neumáticos.',
    'El conjunto tiene dos cortafuegos OPNsense en clúster con conmutación automática, cinco DMZ separadas, un WAF ModSecurity con las reglas OWASP delante de los servidores web, una PKI para los certificados de cliente y un Active Directory sobre LDAPS. Toda la administración pasa por un bastión con doble factor.',
    'Centralicé la supervisión en Wazuh para correlacionar los registros del cortafuegos, del WAF y del SFTP y vigilar la integridad de los archivos.',
    'Aprendí a diseñar una defensa por capas antes de elegir las herramientas.',
  ],
  'gallery' => [
    'Cinco DMZ separadas, detrás de dos cortafuegos redundantes.',
    'Los flujos autorizados y el envío de registros a Wazuh.',
  ],
],

'multi-sites' => [
  'title' => 'Red segura multisitio',
  'summary' => 'Sede y tiendas unidas por VPN IPsec, acceso remoto con doble factor, navegación filtrada.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto individual',
  'story' => [
    'Conecté una sede con sus tiendas por VPN, para una cadena que prevé abrir 90.',
    'La sede funciona con OPNsense y las tiendas con pfSense, unidas por túneles IPsec AES-256, con acceso itinerante OpenVPN protegido por doble factor y navegación filtrada por un proxy Squid.',
    'Los túneles no levantaban entre OPNsense y pfSense. Leyendo los registros vi que los dos no usaban el mismo formato de identificador; lo resolví forzando el ID del par por dirección IP.',
    'Desde entonces, empiezo el diagnóstico de una VPN por sus registros.',
  ],
  'gallery' => [
    'La sede, las dos tiendas y el acceso remoto.',
  ],
],

'retro-rf' => [
  'title' => 'Ingeniería inversa de un mando RF',
  'summary' => 'Captura, decodificación y reenvío de una trama de 433 MHz con radio definida por software.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto en pareja',
  'story' => [
    'En pareja, con dos módulos SDR ADALM-Pluto, capturé la señal de un mando a distancia de 433 MHz para decodificarla y reenviarla.',
    'Tras la captura, demodulamos la trama en Universal Radio Hacker para recuperar su estructura (preámbulo, dirección y orden) antes de reenviarla desde GNU Radio.',
    'La emisión solo funcionó al respetar el protocolo EV1527 del componente: el LED del receptor se encendió. Un código fijo puede, por tanto, reproducirse a voluntad.',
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
  'summary' => 'Un dispositivo Arduino, un servidor Java y un cliente de escritorio unidos por un protocolo propio.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto en equipo',
  'story' => [
    'Diseñé un buzón que avisa en cuanto llega el correo.',
    'Un Arduino Mega lleva los sensores de apertura y de presencia de correo junto con una cerradura de servomotor, y envía un mensaje por el enlace serie. Un servidor Java lo recibe, lo registra y actualiza el estado; un cliente Java Swing lo muestra todo en directo y bloquea el buzón a distancia.',
    'La mayor parte del trabajo se centró en el protocolo de aplicación, del formato de las tramas a la gestión de errores, y en su modelado UML. Aprendí a diseñar un protocolo antes de programarlo.',
  ],
  'stack' => [4 => 'Enlace serie'],
  'gallery' => [
    'La arquitectura: el buzón, el servidor y la aplicación.',
    'El desbloqueo a distancia, mensaje a mensaje.',
    'La maqueta de la aplicación Android.',
    'El formato de los mensajes intercambiados.',
  ],
],

'pentest' => [
  'title' => 'Metodología de pruebas de intrusión',
  'summary' => 'Reconocimiento, mapeo de servicios y fuerza bruta en un laboratorio aislado.',
  'period' => 'Semestre 3',
  'role' => 'Proyecto individual',
  'story' => [
    'Descubrí el pentesting con Kali Linux, en un entorno de pruebas aislado.',
    'Todo giraba en torno al método: delimitar el objetivo, hacer el reconocimiento, mapear los servicios expuestos y luego probar un acceso por fuerza bruta.',
    'Lo hice en paralelo a las SAÉ defensivas y encontré los rastros de mis propios ataques en las alertas del SIEM. Haber hecho el ataque yo mismo me ayuda cuando paso al lado de la defensa.',
  ],
  'stack' => [1 => 'Reconocimiento'],
  'gallery' => [
    'Los pasos seguidos, de la preparación a la revisión de las alertas.',
  ],
],

'playlists' => [
  'title' => 'Gestor de listas de reproducción',
  'summary' => 'Una aplicación Python de línea de comandos sobre MySQL, alimentada por una importación CSV.',
  'period' => 'Semestre 2',
  'role' => 'Proyecto individual',
  'story' => [
    'Creé una aplicación Python de línea de comandos para gestionar un catálogo de canciones y componer listas sobre una base MySQL.',
    'Primero modelé el esquema relacional y luego escribí un script que crea la base y las tablas e importa el catálogo desde un CSV, todo repetible con un solo comando en una máquina vacía.',
    'Me quedan dos reflejos: separar el acceso a los datos de la interfaz y escribir una documentación de instalación lo bastante clara para que otra persona lo reconstruya sin mí.',
  ],
  'gallery' => [
    'Las cuatro tablas de la base y sus relaciones.',
  ],
],

'wifi-campus' => [
  'title' => 'Estudio Wi-Fi del campus',
  'summary' => 'Medidas de potencia, balance de enlace y modelado de la cobertura radio del IUT.',
  'period' => 'Semestre 1',
  'role' => 'Proyecto en equipo',
  'story' => [
    'Medí enlaces reales, tanto de radio como de cable.',
    'En la parte radio, localicé tres puntos de acceso ocultos, medí la potencia en dBm a través de distintos obstáculos y modelé la cobertura en UniFi Design Center a partir de los planos del edificio.',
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
  'summary' => 'Segmentación en VLAN, enrutamiento 802.1Q y procedimiento de recuperación ante desastres.',
  'period' => 'Semestre 1',
  'role' => 'Proyecto individual',
  'story' => [
    'Monté en Cisco Packet Tracer la red completa de una pyme ficticia de diez puestos.',
    'Tiene cuatro VLAN, una por departamento, con un plan de direccionamiento dimensionado departamento por departamento, enrutamiento entre VLAN por 802.1Q y PortFast en los puertos de acceso.',
    'El entregable incluye un documento de recuperación tras fallo: un procedimiento paso a paso, con los comandos. Casi todos los proyectos posteriores me han pedido este tipo de documento.',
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
    'El servidor usa Debian 13. UFW rechaza todo el tráfico entrante salvo la interfaz de Tailscale, más un acceso SSH de emergencia desde la red local. Ningún servicio está expuesto a Internet.',
    'Ollama carga un solo modelo a la vez y lo descarga a los cinco minutos; si no, la memoria se llena. Medí cuatro modelos cuantizados en Q4. Un modelo de 3000 millones de parámetros genera de 7,5 a 7,9 tokens por segundo, uno de 7000 millones baja a 3,5. Open WebUI hace de interfaz y Kiwix sirve la Wikipedia en francés sin conexión, un archivo de 55 GB.',
    'Varias cosas se atascaron. La descarga de los modelos fallaba por direcciones NAT64 que Ollama rechaza: pasé a una descarga directa con comprobación del sha256. La generación de imágenes por CPU tardaba 24 segundos por imagen con un resultado insuficiente, así que la desinstalé. Una herramienta de OSINT en contenedor dejó de responder cuando su proveedor de IA remoto cerró. La reconecté al Ollama local, con una regla de cortafuegos limitada a la subred de Docker.',
    'Un panel en Flask muestra el estado de cada servicio y un histórico de memoria, CPU y disco. Las herramientas de pruebas de intrusión del laboratorio nunca arrancan solas: las lanzo a mano, contra mis propias máquinas. Con 8 GB, cada servicio añadido es una renuncia. Por eso apunto cada cambio con el comando que lo deshace.',
  ],
  'gallery' => [
    'Los servicios de la máquina y las velocidades medidas.',
  ],
],

'deal-sniper' => [
  'title' => 'deal-sniper, bot que vigila anuncios de segunda mano',
  'summary' => 'Un bot que vigila Vinted, eBay y Leboncoin, puntúa cada anuncio sobre 100 y avisa por Discord, iPhone y correo.',
  'period' => 'Desde octubre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'Buscaba material de segunda mano sin pasar las tardes en las webs de anuncios. Antes de escribir una línea, probé cada plataforma en directo. La antigua API de Vinted devolvía un error 404, lo que rompe la mayoría de los proyectos existentes. Leboncoin responde con un captcha desde la primera petición.',
    'Así que escribí el bot en lugar de reutilizar uno. Vinted pasa por su API interna, eBay por su API oficial. Con Leboncoin no esquivo nada: el bot lee por IMAP las alertas oficiales por correo de la plataforma.',
    'Los proyectos existentes avisan por palabras clave. Yo quería un juicio sobre el precio. La puntuación compara el anuncio con la mediana de los anuncios del mismo modelo ya vistos, tras normalizar los títulos. Por encima de un 60 % de rebaja, la puntuación baja: un anuncio demasiado bueno suele ser una estafa antes que una ganga. También cuentan la valoración del vendedor, la descripción, las fotos y la antigüedad del anuncio.',
    'El bot corre como servicio systemd en mi VPS. Tiene tres canales y tres umbrales: Discord a partir de 55, una notificación en el iPhone por ntfy a partir de 70 y un correo a partir de 85. Avisa, no compra nada.',
    'Los límites están escritos en el README. La API de Vinted puede cambiar sin aviso, así que el bot registra el error en lugar de devolver una lista vacía. Las listas de palabras clave fallan ante una simple errata: durante las pruebas, un anuncio de material bloqueado se coló por una letra de más.',
  ],
  'gallery' => [
    'El recorrido de un anuncio, de la fuente a la alerta.',
  ],
],

'android-tv-debloat' => [
  'title' => 'Android TV: limpieza reversible y launcher modificado',
  'summary' => 'Una tele con Android 11 sin su publicidad gracias a ADB, sin root, con un launcher de código abierto que amplié en Java.',
  'period' => 'Diciembre de 2026',
  'role' => 'Proyecto personal',
  'story' => [
    'La tele de casa, una Continental Edison 4K con Android 11, mostraba publicidad y recomendaciones desde la pantalla de inicio. Mis condiciones: sin root, sin flashear nada, todo reversible y sin romper nada de lo que usa la familia.',
    'Partí de CleanYourTV, un proyecto de código abierto con licencia MIT que controla la tele por ADB a través del Wi-Fi. El código base no es mío. Los paquetes se desactivan, nunca se desinstalan: ocho en total, con una copia antes del primer cambio y un script de restauración.',
    'Un incidente me frenó. La pantalla de inicio volvía a una actividad de recuperación y el script lo deshacía todo. La causa: la red Wi-Fi guardada pertenecía al paquete que quería desactivar. Cortarlo habría cortado el Wi-Fi y, con él, ADB. Hice que la tele olvidara la red y la volví a introducir para que cambiara de propietario, lo comprobé con dumpsys y seguí.',
    'Mis añadidos al launcher, en Java: una galería de fondos con vista previa, un color de texto que sigue la luminosidad del fondo y un reproductor de vídeo en bucle. El launcher no pide ningún permiso de red y el APK se queda por debajo de 640 KB. Para compartir pantalla desde Windows, leí los repositorios y los permisos de cada candidato y descarté los que no estaban probados.',
    'Al final, la depuración queda desactivada y un script confirma que el puerto 5555 está cerrado. Un ADB abierto en la red habría anulado todo lo demás.',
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
  'summary' => 'Auditoría de red y desmontaje de un aparato Android de mi propiedad: una carpeta Samba abierta a escritura y un reflasheo a Linux a la espera de acceso UART.',
  'period' => 'Desde octubre de 2026',
  'role' => 'Proyecto personal, material propio',
  'story' => [
    'Había en casa un descodificador IPTV con la suscripción caducada. Arranca y se conecta al Wi-Fi, pero su aplicación ya no alcanza su portal. Es material mío, probado en mi propia red. Lo convertí en un ejercicio.',
    'Un escaneo completo con nmap solo muestra dos puertos abiertos, los del recurso compartido. Detrás hay un Samba 3.5.11 de 2011 que solo habla SMBv1, sin firma y con acceso de invitado. Creé una carpeta en el almacenamiento sin autenticarme. Cualquier aparato de la red local puede, por tanto, leer y escribir ahí.',
    'Intenté instalar una aplicación dejando un APK por ese recurso. El archivo llega, pero el firmware no ofrece ninguna forma de instalarlo: ni ADB ni opciones de desarrollador. Así que abrí el aparato. El procesador es un HiSilicon Hi3798M V100, con una eMMC de 4 GB.',
    'Instalarle Linux es posible sobre el papel. No existe una imagen lista y un arranque seguro puede bloquearlo todo: solo el puerto serie lo dirá. Espero un adaptador USB-TTL de 3,3 V para leer el registro de arranque. Mientras tanto, redacté la lista de lo que el fabricante debería haber corregido en el recurso compartido.',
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
    'Construí un juego de entrenamiento a partir de esos apuntes: 539 preguntas tipo test, los seis puntos de control, un examen de prueba, fichas, laboratorios, un terminal Cisco simulado, ejercicios de subredes y de IPv6 y tres minijuegos en 3D. Unas tarjetas Leitner hacen volver los conceptos a intervalos.',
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
  'summary' => 'Una llave USB con ESP32-S3 para demostraciones de concienciación BadUSB, controlada desde una interfaz web.',
  'period' => 'Desde noviembre de 2026',
  'role' => 'Proyecto personal, uso didáctico',
  'story' => [
    'El T-Dongle S3 de LilyGO es una llave USB construida sobre un ESP32-S3, con una pequeña pantalla, un LED y un lector microSD. Su controlador USB OTG le permite hacerse pasar por un teclado: la base de un BadUSB.',
    'Lo uso para demostraciones de concienciación con el firmware libre FleaByte: interfaz web sin conexión, cargas DuckyScript, distribución de teclado en AZERTY francés. La carga de demostración abre el Bloc de notas y escribe un mensaje, nada destructivo.',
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
    'En la PS4 me apoyo en GoldHEN, un homebrew enabler de código abierto cuyo repositorio está enlazado más abajo. El trabajo sigue en marcha: aquí describiré el material y el método cuando esté terminado.',
  ],
  'gallery' => [
    'En qué punto está cada consola.',
  ],
],

'modding-switch' => [
  'title' => 'Modchip en una Switch Lite',
  'summary' => 'Modchip RP2040 instalado con microsoldadura, volcado de la NAND y emuMMC aislada con Atmosphère.',
  'role' => 'Proyecto personal',
  'story' => [
    'Instalé un modchip en una Switch Lite, enteramente a mano.',
    'La placa PicoFly lleva un RP2040 y se cablea al punto de prueba del procesador con hilo de 0,1 mm. Las pistas miden una fracción de milímetro y una sola soldadura fría impide que la consola arranque.',
    'Compré la placa PicoFly RP2040 en AliExpress.',
    'Una vez funcionó el glitch, volqué la NAND, guardé las claves de la consola y particioné una tarjeta SD para alojar una emuMMC: el sistema original queda intacto por un lado y el entorno modificado por otro.',
    'Salí con la microsoldadura bajo microscopio estereoscópico y con una regla de aislamiento: nada de lo hecho en la partición modificada debe llegar nunca a la original.',
  ],
  'stack' => [2 => 'Microsoldadura'],
  'gallery' => [
    'Las pruebas se hacen en una copia, el sistema original queda intacto.',
  ],
],

'jailbreak-iphone' => [
  'title' => 'Jailbreak de un iPhone 7',
  'summary' => 'Jailbreak rootless de un iPhone 7 con Dopamine, y lo que sustituyó a Cydia.',
  'role' => 'Proyecto personal',
  'story' => [
    'Hice el jailbreak de un viejo iPhone 7 con Dopamine, un jailbreak de código abierto publicado por opa334.',
    'Dopamine es rootless y semi-untethered: no toca el volumen del sistema, instala sus archivos aparte y se vuelve a lanzar desde su app tras cada reinicio. Es compatible con el iPhone 7 (chip A10) en iOS 15, la última versión mayor que recibió este teléfono.',
    'Durante años, Cydia, la app de Jay Freeman (saurik), fue el gestor de paquetes de los tweaks. Los jailbreaks rootless usan Sileo o Zebra, que instalan paquetes Debian desde repositorios APT.',
    'Me quedo con cómo iOS aísla el sistema, entre sandbox, firma de código y volumen del sistema sellado, y por qué un jailbreak reciente evita escribir en él.',
  ],
  'stack' => [3 => 'Jailbreak rootless'],
  'links' => [1 => 'Sitio oficial de Dopamine', 2 => 'Cydia, de saurik'],
  'gallery' => [
    'Un jailbreak rootless deja el sistema intacto.',
  ],
],

'jellyfin' => [
  'title' => 'Servidor Jellyfin',
  'summary' => 'Un PC viejo convertido en servidor multimedia, accesible a distancia por HTTPS.',
  'role' => 'Proyecto personal',
  'story' => [
    'Reciclé un PC viejo como servidor multimedia doméstico, sobre todo para dejar de pagar suscripciones.',
    'Jellyfin funciona en Linux detrás de un proxy inverso Nginx que da acceso remoto por HTTPS. Activé la transcodificación por hardware para adaptar el flujo a la conexión y creé cuentas separadas para la familia.',
    'Aprendí a hacer accesible desde el exterior un servicio autoalojado mediante un proxy inverso.',
  ],
  'gallery' => [
    'El servidor, en casa y desde fuera.',
  ],
],

'nvr' => [
  'title' => 'Grabador de vídeo doméstico',
  'summary' => 'Un NVR local para mis cámaras TAPO por RTSP, consultado a través de una VPN.',
  'role' => 'Proyecto personal',
  'story' => [
    'Convertí otro PC viejo en grabador de vídeo para mis cámaras.',
    'Las cámaras TP-Link TAPO envían flujos RTSP a una máquina Linux Mint; unos scripts Bash los graban sin parar y rotan las grabaciones para que el disco nunca se llene. Todo queda en local, nunca en la nube.',
    'Consulto las cámaras por VPN, sin abrir puertos en mi router, y controlo toda la cadena.',
  ],
  'gallery' => [
    'La grabación y la consulta por VPN.',
  ],
],

'thinkpad' => [
  'title' => 'Renovación de un ThinkPad T480s',
  'summary' => 'Un portátil de segunda mano reconstruido, con arranque dual Linux y Windows.',
  'role' => 'Proyecto personal',
  'story' => [
    'Compré un ThinkPad T480s de segunda mano y lo reconstruí yo mismo.',
    'Lo desmonté por completo, le puse 16 GB de RAM y un SSD NVMe de 512 GB, y cambié la batería interna. Después instalé un arranque dual Linux Mint y Windows 11 en GPT con los ajustes UEFI correspondientes.',
    'Es mi equipo de uso diario. Desde entonces, elijo y cambio yo mismo los componentes.',
  ],
  'gallery' => [
    'Las piezas cambiadas y los dos sistemas instalados.',
  ],
],

'ce-site' => [
  'title' => 'La creación de este sitio',
  'summary' => 'Un portfolio en PHP sin compilación, en seis idiomas, con un escritorio al estilo macOS, una pantalla de inicio al estilo iOS y mi área privada en MySQL.',
  'period' => 'Desde 2025',
  'role' => 'Proyecto personal',
  'story' => [
    'Escribí este sitio en PHP sin framework ni paso de compilación: los archivos van tal cual a IONOS. Existe en seis idiomas, y un script bloquea la publicación mientras falte una traducción.',
    'La página de inicio es un escritorio al estilo macOS: barra de menús, Dock con ampliación y ventanas que se arrastran y se minimizan con el efecto genio. En el móvil se convierte en una pantalla de inicio de iOS de dos páginas, con la búsqueda al deslizar hacia abajo y el selector de apps al deslizar hacia arriba. Todo está escrito en JavaScript nativo; solo el globo de proyectos usa three.js, y el sitio clásico conserva GSAP para sus animaciones.',
    'Detrás de «Área privada» hay un panel autenticado con sesión PHP sobre MySQL: recordatorios, un calendario sincronizado con el horario del IUT, notas, seguimiento de la búsqueda de alternancia y un lector de mi bóveda Obsidian enlazada a GitHub.',
    'En seguridad, cada script inline lleva un nonce CSP, las cabeceras son estrictas (CSP, HSTS), el formulario pasa por Cloudflare Turnstile y ningún secreto llega al navegador. El código de la parte pública está en GitHub, sin los archivos de configuración ni el área privada.',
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
    'Fue mi primera prueba de concepto HID, antes del T-Dongle S3. La hice en un entorno de pruebas aislado para un taller de concienciación.',
    'Un microcontrolador programado como HID se hace pasar por un teclado y escribe un script en cuanto se conecta. Nunca se ejecutó fuera de mi propia máquina.',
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
