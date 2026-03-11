<?php
require_once dirname(__FILE__) . "/wp-load.php";
header("Content-Type: text/plain; charset=utf-8");

// For each page, we read the German content from DB, then str_replace the text
// This preserves ALL HTML, WordPress blocks, images, links etc.

$pages_config = [
    // ============ GESCHICHTE ============
    // Missing: en, pl, ro, es
    'geschichte' => [
        'titles' => [
            'en' => 'History',
            'pl' => 'Historia',
            'ro' => 'Istorie',
            'es' => 'Historia',
        ],
        'meta_descs' => [
            'en' => 'History of the Schwanenburg building in Panketal - from the imperial railway station to modern apartments near Berlin-Buch.',
            'pl' => 'Historia budynku Schwanenburg w Panketal - od stacji cesarskiej do nowoczesnych apartamentów w pobliżu Berlin-Buch.',
            'ro' => 'Istoria clădirii Schwanenburg din Panketal - de la gara imperială la apartamente moderne lângă Berlin-Buch.',
            'es' => 'Historia del edificio Schwanenburg en Panketal - de la estación imperial a apartamentos modernos cerca de Berlín-Buch.',
        ],
        'replacements' => [
            'Geschichte' => ['en' => 'History', 'pl' => 'Historia', 'ro' => 'Istorie', 'es' => 'Historia'],
            'Ein Teil der Schwanenburg geht auf den ehemaligen Kaiserbahnhof Potsdam-Wildpark zurück, heute Halt Park Sanssouci, das wurde von Karl Liebscher vom Geschichtsverein Panketal' => [
                'en' => 'Part of the Schwanenburg building originates from the former Imperial Railway Station Potsdam-Wildpark, now Park Sanssouci stop, as researched by Karl Liebscher from the Panketal Historical Society',
                'pl' => 'Część budynku Schwanenburg pochodzi z dawnej stacji cesarskiej Potsdam-Wildpark, dziś przystanek Park Sanssouci, co zostało zbadane przez Karla Liebschera z Towarzystwa Historycznego Panketal',
                'ro' => 'O parte a clădirii Schwanenburg provine din fosta Gară Imperială Potsdam-Wildpark, astăzi stația Park Sanssouci, cercetată de Karl Liebscher de la Societatea Istorică Panketal',
                'es' => 'Parte del edificio Schwanenburg proviene de la antigua Estación Imperial Potsdam-Wildpark, hoy parada Park Sanssouci, investigado por Karl Liebscher de la Sociedad Histórica de Panketal',
            ],
            'recherchiert. Das Fachwerkhaus war ein Empfangsgebäude des 1868 errichteten Kaiserbahnhofs. Dazu gibt es auch ein Buch von' => [
                'en' => 'researched. The half-timbered house was a reception building of the imperial railway station built in 1868. There is also a book by',
                'pl' => 'zbadane. Dom szachulcowy był budynkiem recepcyjnym stacji cesarskiej zbudowanej w 1868 roku. Istnieje również książka autorstwa',
                'ro' => 'cercetată. Casa cu schelet de lemn a fost o clădire de recepție a gării imperiale construită în 1868. Există și o carte de',
                'es' => 'investigado. La casa de entramado de madera era un edificio de recepción de la estación imperial construida en 1868. También hay un libro de',
            ],
            'Ab 1905 wurde dieser Bahnhof abgerissen weil er zu klein wurde, es entstand der neue Kaiserbahnhof, der heute als DB Akademie in einem sonst kaum genutzten Bahnhof steht. Die alten Fachwerkbauten wurden eingelagert, seit 1912 war deren Verbleib ungeklärt. Zur selben Zeit entstand in Schwanebeck an der Bucher Chaussee ein Gasthaus namens "Schwanenburg", gebaut von Otto Pierau. Die Schwanenburg wurde erfolgreich als Gasthaus, Kaffeehaus, aber auch als Baumschule und für unterschiedliche Tanzveranstaltungen genutzt.' => [
                'en' => 'From 1905, this station was demolished because it became too small, and the new Imperial Railway Station was built, which today serves as the DB Academy in an otherwise rarely used station. The old half-timbered buildings were stored, and since 1912 their whereabouts remained unknown. At the same time, an inn called "Schwanenburg" was built by Otto Pierau on Bucher Chaussee in Schwanebeck. The Schwanenburg was successfully used as an inn, coffee house, but also as a tree nursery and for various dance events.',
                'pl' => 'Od 1905 roku stacja ta została rozebrana, ponieważ stała się zbyt mała, i zbudowano nową stację cesarską, która dziś służy jako Akademia DB w ledwo używanej stacji. Stare budynki szachulcowe zostały zmagazynowane, a od 1912 roku ich losy pozostawały nieznane. W tym samym czasie w Schwanebeck przy Bucher Chaussee powstał zajazd o nazwie "Schwanenburg", zbudowany przez Otto Pierau. Schwanenburg z powodzeniem służył jako zajazd, kawiarnia, ale także jako szkółka drzew i miejsce różnych imprez tanecznych.',
                'ro' => 'Din 1905, această gară a fost demolată deoarece devenise prea mică, și a fost construită noua Gară Imperială, care astăzi funcționează ca Academia DB într-o gară altfel rar utilizată. Clădirile vechi cu schelet de lemn au fost depozitate, iar din 1912 localizarea lor a rămas necunoscută. În aceeași perioadă, un han numit "Schwanenburg" a fost construit de Otto Pierau pe Bucher Chaussee în Schwanebeck. Schwanenburg a fost folosit cu succes ca han, cafenea, dar și ca pepinieră și pentru diverse evenimente de dans.',
                'es' => 'A partir de 1905, esta estación fue demolida porque se quedó pequeña, y se construyó la nueva Estación Imperial, que hoy funciona como Academia DB en una estación apenas utilizada. Los antiguos edificios de entramado fueron almacenados, y desde 1912 su paradero permaneció desconocido. Al mismo tiempo, se construyó una posada llamada "Schwanenburg" por Otto Pierau en Bucher Chaussee en Schwanebeck. La Schwanenburg se utilizó con éxito como posada, cafetería, pero también como vivero y para diversos eventos de baile.',
            ],
            'Die alte Kassettendecke aus Pinienholz des Kaiserbahnhofes blieb bis heute erhalten, auch die massive Eingangstür.' => [
                'en' => 'The old coffered ceiling made of pine wood from the Imperial Railway Station has been preserved to this day, as has the massive entrance door.',
                'pl' => 'Stary kasetonowy sufit z drewna sosnowego ze stacji cesarskiej zachował się do dziś, podobnie jak masywne drzwi wejściowe.',
                'ro' => 'Tavanul cazetat vechi din lemn de pin de la Gara Imperială s-a păstrat până în ziua de azi, la fel ca și ușa masivă de la intrare.',
                'es' => 'El antiguo artesonado de madera de pino de la Estación Imperial se ha conservado hasta hoy, al igual que la maciza puerta de entrada.',
            ],
            'Nach dem zweiten Weltkrieg wurde das Gebäude, das zeitweise an der besonders bewachten Grenze zwischen Ost-Berlin und Brandenburg war, zum Teil von sowjetischen Soldaten bewohnt, dann an die Familie Pierau zurückgegeben, und als Gaststätte, Veranstaltungsraum mit unterschiedlichen Pächtern genutzt. In den letzten ca. 15 Jahren vor der Wende 1989 verfiel es wegen fehlender Renovierung. Ein Erbe der Familie Pierau verzichtete auf das Erbe, somit wurde es Eigentum der Gemeinde.' => [
                'en' => 'After World War II, the building, which was at times located at the heavily guarded border between East Berlin and Brandenburg, was partly inhabited by Soviet soldiers, then returned to the Pierau family, and used as a restaurant and event space with various tenants. In the last approximately 15 years before the reunification in 1989, it fell into disrepair due to lack of renovation. An heir of the Pierau family renounced the inheritance, and it became municipal property.',
                'pl' => 'Po drugiej wojnie światowej budynek, który okresowo znajdował się przy szczególnie strzeżonej granicy między Berlinem Wschodnim a Brandenburgią, był częściowo zamieszkany przez żołnierzy radzieckich, następnie zwrócony rodzinie Pierau i wykorzystywany jako restauracja i sala imprezowa z różnymi dzierżawcami. W ostatnich ok. 15 latach przed zjednoczeniem w 1989 roku popadł w ruinę z powodu braku remontów. Spadkobierca rodziny Pierau zrzekł się spadku, więc budynek stał się własnością gminy.',
                'ro' => 'După al Doilea Război Mondial, clădirea, care se afla temporar la granița puternic păzită dintre Berlinul de Est și Brandenburg, a fost parțial locuită de soldați sovietici, apoi returnată familiei Pierau și folosită ca restaurant și spațiu de evenimente cu diverși chiriași. În ultimii aproximativ 15 ani înainte de reunificare în 1989, s-a deteriorat din cauza lipsei renovărilor. Un moștenitor al familiei Pierau a renunțat la moștenire, iar clădirea a devenit proprietate comunală.',
                'es' => 'Después de la Segunda Guerra Mundial, el edificio, que a veces se encontraba en la frontera fuertemente vigilada entre Berlín Este y Brandeburgo, fue parcialmente habitado por soldados soviéticos, luego devuelto a la familia Pierau y utilizado como restaurante y sala de eventos con diversos inquilinos. En los últimos aproximadamente 15 años antes de la reunificación en 1989, cayó en ruinas por falta de renovación. Un heredero de la familia Pierau renunció a la herencia, por lo que se convirtió en propiedad municipal.',
            ],
            'Nach der Wende kaufte es der Unternehmer Bernd Sparfeld von der Gemeinde, es erfolgten ein paar oberflächliche Renovierungen. Ein Bürogebäude wurde direkt daneben gebaut, beide Gebäude wurden für den Vertrieb von Druckern genutzt. Der Altbau wurde im Erdgeschoss als Lager genutzt, im 1. Stock und im Dachgeschoss waren Büros bzw. Firmenwohnungen.' => [
                'en' => 'After reunification, the entrepreneur Bernd Sparfeld bought it from the municipality, and some superficial renovations were carried out. An office building was built right next to it, both buildings were used for the distribution of printers. The old building was used as storage on the ground floor, while the first floor and attic contained offices and company apartments.',
                'pl' => 'Po zjednoczeniu przedsiębiorca Bernd Sparfeld kupił go od gminy i przeprowadzono kilka powierzchownych renowacji. Bezpośrednio obok wybudowano biurowiec, oba budynki były wykorzystywane do dystrybucji drukarek. Stary budynek na parterze służył jako magazyn, na pierwszym piętrze i poddaszu znajdowały się biura i mieszkania firmowe.',
                'ro' => 'După reunificare, antreprenorul Bernd Sparfeld l-a cumpărat de la municipalitate și au fost efectuate câteva renovări superficiale. O clădire de birouri a fost construită chiar lângă ea, ambele clădiri fiind folosite pentru distribuția de imprimante. Clădirea veche a fost folosită ca depozit la parter, iar la etajul 1 și mansardă se aflau birouri și apartamente de firmă.',
                'es' => 'Después de la reunificación, el empresario Bernd Sparfeld lo compró del municipio y se realizaron algunas renovaciones superficiales. Se construyó un edificio de oficinas justo al lado, ambos edificios se utilizaron para la distribución de impresoras. El edificio antiguo se usó como almacén en la planta baja, mientras que el primer piso y el ático contenían oficinas y apartamentos de la empresa.',
            ],
            'Zwischen ca. 2005 bis 2015 wurde der Altbau, nun im Besitz der Witwe und Tochter Sparfeld, nicht mehr genutzt.' => [
                'en' => 'Between approximately 2005 and 2015, the old building, now owned by the Sparfeld widow and daughter, was no longer in use.',
                'pl' => 'W latach ok. 2005-2015 stary budynek, będący teraz własnością wdowy i córki Sparfeldów, nie był już używany.',
                'ro' => 'Între aproximativ 2005 și 2015, clădirea veche, acum în proprietatea văduvei și fiicei Sparfeld, nu a mai fost utilizată.',
                'es' => 'Entre aproximadamente 2005 y 2015, el edificio antiguo, ahora propiedad de la viuda e hija de Sparfeld, dejó de utilizarse.',
            ],
            'Ab 2015 wurde renoviert, der Altbau wird seit 2019 als Apartmenthaus genutzt.' => [
                'en' => 'Renovation began in 2015, and the old building has been used as an apartment house since 2019.',
                'pl' => 'Od 2015 roku prowadzono renowację, stary budynek jest od 2019 roku używany jako dom apartamentowy.',
                'ro' => 'Renovarea a început în 2015, iar clădirea veche este folosită ca bloc de apartamente din 2019.',
                'es' => 'La renovación comenzó en 2015, y el edificio antiguo se utiliza como casa de apartamentos desde 2019.',
            ],
        ],
    ],

    // ============ STELLENANGEBOTE ============
    // Missing: en, pl, ro, fr, es
    'stellenangebote' => [
        'titles' => [
            'en' => 'Job Offers',
            'pl' => 'Oferty pracy',
            'ro' => 'Oferte de muncă',
            'fr' => 'Offres d\'emploi',
            'es' => 'Ofertas de empleo',
        ],
        'meta_descs' => [
            'en' => 'Job offers at Schwanenburg Apartments in Panketal near Berlin - Managing Director position available.',
            'pl' => 'Oferty pracy w Schwanenburg Apartments w Panketal koło Berlina - dostępne stanowisko dyrektora zarządzającego.',
            'ro' => 'Oferte de muncă la Schwanenburg Apartments din Panketal lângă Berlin - post de director general disponibil.',
            'fr' => 'Offres d\'emploi chez Schwanenburg Apartments à Panketal près de Berlin - poste de directeur général disponible.',
            'es' => 'Ofertas de empleo en Schwanenburg Apartments en Panketal cerca de Berlín - puesto de director general disponible.',
        ],
        'replacements' => [
            'Stellenangebote' => ['en' => 'Job Offers', 'pl' => 'Oferty pracy', 'ro' => 'Oferte de muncă', 'fr' => 'Offres d\'emploi', 'es' => 'Ofertas de empleo'],
            'Geschäftsführer/in m/w/d für Apartmenthaus in Panketal' => [
                'en' => 'Managing Director (m/f/d) for Apartment House in Panketal',
                'pl' => 'Dyrektor zarządzający (m/k) domu apartamentowego w Panketal',
                'ro' => 'Director general (m/f) pentru casa de apartamente din Panketal',
                'fr' => 'Directeur/Directrice de maison d\'appartements à Panketal',
                'es' => 'Director/a general para casa de apartamentos en Panketal',
            ],
            'Panketal, Deutschland' => ['en' => 'Panketal, Germany', 'pl' => 'Panketal, Niemcy', 'ro' => 'Panketal, Germania', 'fr' => 'Panketal, Allemagne', 'es' => 'Panketal, Alemania'],
            'Angestellte/r' => ['en' => 'Employee', 'pl' => 'Pracownik', 'ro' => 'Angajat', 'fr' => 'Employé(e)', 'es' => 'Empleado/a'],
            'Die Schwanenburg Apartments sind eine moderne Anlage mit gepflegten Ferienwohnungen und Gästezimmern in Panketal, direkt an der Grenze zu Berlin-Buch. Unsere Gäste sind überwiegend Dienstreisende und Angehörige des Helios-Klinikums.' => [
                'en' => 'The Schwanenburg Apartments are a modern facility with well-maintained vacation apartments and guest rooms in Panketal, directly on the border of Berlin-Buch. Our guests are predominantly business travelers and relatives of Helios Clinic patients.',
                'pl' => 'Schwanenburg Apartments to nowoczesny obiekt z zadbanymi apartamentami wakacyjnymi i pokojami gościnnymi w Panketal, bezpośrednio na granicy z Berlin-Buch. Naszymi gośćmi są głównie podróżni służbowi i bliscy pacjentów kliniki Helios.',
                'ro' => 'Schwanenburg Apartments este o facilitate modernă cu apartamente de vacanță și camere de oaspeți bine întreținute în Panketal, direct la granița cu Berlin-Buch. Oaspeții noștri sunt în principal călători de afaceri și rude ale pacienților Clinicii Helios.',
                'fr' => 'Les Schwanenburg Apartments sont un établissement moderne avec des appartements de vacances et des chambres d\'hôtes bien entretenus à Panketal, directement à la frontière de Berlin-Buch. Nos clients sont principalement des voyageurs d\'affaires et des proches des patients de la Clinique Helios.',
                'es' => 'Los Schwanenburg Apartments son unas instalaciones modernas con apartamentos vacacionales y habitaciones de huéspedes bien cuidados en Panketal, directamente en la frontera con Berlín-Buch. Nuestros huéspedes son principalmente viajeros de negocios y familiares de pacientes de la Clínica Helios.',
            ],
            'Profil' => ['en' => 'Profile', 'pl' => 'Profil', 'ro' => 'Profil', 'fr' => 'Profil', 'es' => 'Perfil'],
            'Mehrjährige Berufserfahrung auf der Leitungsebene in der Hotellerie, oder eines anderen Betriebes' => [
                'en' => 'Several years of management experience in the hotel industry or another business',
                'pl' => 'Wieloletnie doświadczenie na stanowisku kierowniczym w hotelarstwie lub innym przedsiębiorstwie',
                'ro' => 'Experiență de mai mulți ani la nivel de conducere în industria hotelieră sau într-o altă afacere',
                'fr' => 'Plusieurs années d\'expérience en gestion dans l\'hôtellerie ou dans une autre entreprise',
                'es' => 'Varios años de experiencia en gestión en la industria hotelera u otro negocio',
            ],
            'Erfahrung im Führen von Mitarbeitern, Motivation des Teams' => [
                'en' => 'Experience in leading employees, team motivation',
                'pl' => 'Doświadczenie w kierowaniu pracownikami, motywacja zespołu',
                'ro' => 'Experiență în conducerea angajaților, motivarea echipei',
                'fr' => 'Expérience dans la gestion du personnel, motivation de l\'équipe',
                'es' => 'Experiencia en la dirección de empleados, motivación del equipo',
            ],
            'Ständige persönliche Lernbereitschaft, hohe persönliche Motivation' => [
                'en' => 'Constant willingness to learn, high personal motivation',
                'pl' => 'Stała gotowość do nauki, wysoka motywacja osobista',
                'ro' => 'Disponibilitate constantă de a învăța, motivație personală ridicată',
                'fr' => 'Volonté constante d\'apprendre, forte motivation personnelle',
                'es' => 'Disposición constante para aprender, alta motivación personal',
            ],
            'Unternehmerisches Denken und Handeln. Z.B. Kommunikationsstark, flexibel und ein Organisationstalent' => [
                'en' => 'Entrepreneurial thinking and action. E.g. strong communication skills, flexible and organizational talent',
                'pl' => 'Przedsiębiorcze myślenie i działanie. Np. silne umiejętności komunikacyjne, elastyczność i talent organizacyjny',
                'ro' => 'Gândire și acțiune antreprenorială. De ex. abilități puternice de comunicare, flexibilitate și talent organizatoric',
                'fr' => 'Pensée et action entrepreneuriales. Ex. excellentes compétences en communication, flexibilité et talent d\'organisation',
                'es' => 'Pensamiento y acción empresarial. Ej. fuertes habilidades de comunicación, flexibilidad y talento organizativo',
            ],
            'Aufgaben' => ['en' => 'Tasks', 'pl' => 'Zadania', 'ro' => 'Sarcini', 'fr' => 'Missions', 'es' => 'Tareas'],
            'Leitung das Apartmenthauses, operativ und kaufmännisch' => [
                'en' => 'Management of the apartment house, operational and commercial',
                'pl' => 'Zarządzanie domem apartamentowym, operacyjne i handlowe',
                'ro' => 'Conducerea casei de apartamente, operațional și comercial',
                'fr' => 'Direction de la maison d\'appartements, opérationnel et commercial',
                'es' => 'Dirección de la casa de apartamentos, operativa y comercial',
            ],
            'Kaufmännische Verantwortung für Umsatz, Budget und Kostenmanagement' => [
                'en' => 'Commercial responsibility for revenue, budget and cost management',
                'pl' => 'Odpowiedzialność handlowa za obroty, budżet i zarządzanie kosztami',
                'ro' => 'Responsabilitate comercială pentru venituri, buget și managementul costurilor',
                'fr' => 'Responsabilité commerciale pour le chiffre d\'affaires, le budget et la gestion des coûts',
                'es' => 'Responsabilidad comercial de ingresos, presupuesto y gestión de costes',
            ],
            'Begeistern Sie das Team, fördern und und entwickeln Sie es weiter in der Rolle als Geschäftsführer m/w/d' => [
                'en' => 'Inspire the team, promote and develop it further in the role of Managing Director',
                'pl' => 'Inspiruj zespół, wspieraj i rozwijaj go dalej w roli dyrektora zarządzającego',
                'ro' => 'Inspirați echipa, promovați-o și dezvoltați-o în rolul de Director General',
                'fr' => 'Inspirez l\'équipe, encouragez-la et développez-la dans le rôle de Directeur Général',
                'es' => 'Inspire al equipo, promuévalo y desarróllelo en el rol de Director General',
            ],
            'Ansprechpartner für die Belange der Gäste, des Teams und der Lieferanten' => [
                'en' => 'Contact person for the concerns of guests, the team and suppliers',
                'pl' => 'Osoba kontaktowa w sprawach gości, zespołu i dostawców',
                'ro' => 'Persoană de contact pentru nevoile oaspeților, echipei și furnizorilor',
                'fr' => 'Interlocuteur pour les besoins des clients, de l\'équipe et des fournisseurs',
                'es' => 'Persona de contacto para las necesidades de los huéspedes, el equipo y los proveedores',
            ],
            'Sicherstellen dass unsere Standards eingehalten und wenn nötig optimiert werden' => [
                'en' => 'Ensure that our standards are maintained and optimized when necessary',
                'pl' => 'Zapewnienie przestrzegania naszych standardów i ich optymalizacja w razie potrzeby',
                'ro' => 'Asigurarea respectării standardelor noastre și optimizarea lor când este necesar',
                'fr' => 'S\'assurer que nos standards sont respectés et optimisés si nécessaire',
                'es' => 'Asegurar que nuestros estándares se mantengan y optimicen cuando sea necesario',
            ],
            'Sicherstellen, dass die Apartments in tadellosem Zustand sind, Organisation und Kontrolle der Reparaturen mit dem Hausmeister' => [
                'en' => 'Ensure that the apartments are in impeccable condition, organize and supervise repairs with the caretaker',
                'pl' => 'Zapewnienie, że apartamenty są w nienagannym stanie, organizacja i kontrola napraw z dozorcą',
                'ro' => 'Asigurarea că apartamentele sunt într-o stare impecabilă, organizarea și controlul reparațiilor cu administratorul',
                'fr' => 'S\'assurer que les appartements sont en parfait état, organiser et contrôler les réparations avec le concierge',
                'es' => 'Asegurar que los apartamentos estén en condiciones impecables, organizar y controlar las reparaciones con el conserje',
            ],
            'Was wir bieten' => ['en' => 'What we offer', 'pl' => 'Co oferujemy', 'ro' => 'Ce oferim', 'fr' => 'Ce que nous offrons', 'es' => 'Lo que ofrecemos'],
            'Schöne Wohnung im Apartmenthaus' => [
                'en' => 'Beautiful apartment in the apartment house',
                'pl' => 'Piękne mieszkanie w domu apartamentowym',
                'ro' => 'Apartament frumos în casa de apartamente',
                'fr' => 'Bel appartement dans la maison d\'appartements',
                'es' => 'Hermoso apartamento en la casa de apartamentos',
            ],
            'Optimale Gestaltungsmöglichkeiten, Anteile am Unternehmen mit der Möglichkeit, das Unternehmen komplett zu übernehmen' => [
                'en' => 'Optimal creative opportunities, shares in the company with the possibility of taking over the company completely',
                'pl' => 'Optymalne możliwości kształtowania, udziały w firmie z możliwością całkowitego przejęcia firmy',
                'ro' => 'Oportunități optime de creație, acțiuni în companie cu posibilitatea de a prelua complet compania',
                'fr' => 'Possibilités de création optimales, parts dans l\'entreprise avec la possibilité de reprendre entièrement l\'entreprise',
                'es' => 'Óptimas posibilidades de diseño, participación en la empresa con la posibilidad de adquirir la empresa por completo',
            ],
            'Attraktives und leistungsorientiertes Vergütungssystem' => [
                'en' => 'Attractive and performance-based compensation system',
                'pl' => 'Atrakcyjny system wynagrodzeń oparty na wynikach',
                'ro' => 'Sistem de remunerare atractiv și bazat pe performanță',
                'fr' => 'Système de rémunération attractif et basé sur la performance',
                'es' => 'Sistema de compensación atractivo y basado en el rendimiento',
            ],
            'Vielseitiges eigenverantwortliches Arbeiten zusammen mit einem bestehenden leistungsstarken Team' => [
                'en' => 'Versatile independent work together with an existing high-performing team',
                'pl' => 'Wszechstronna samodzielna praca razem z istniejącym wydajnym zespołem',
                'ro' => 'Muncă versatilă și independentă împreună cu o echipă performantă existentă',
                'fr' => 'Travail polyvalent et autonome au sein d\'une équipe performante existante',
                'es' => 'Trabajo versátil e independiente junto con un equipo existente de alto rendimiento',
            ],
            'Die Möglichkeit, eigene Ideen zur Weiterentwicklung unseres Konzeptes einzubringen' => [
                'en' => 'The opportunity to contribute your own ideas for the further development of our concept',
                'pl' => 'Możliwość wnoszenia własnych pomysłów na dalszy rozwój naszej koncepcji',
                'ro' => 'Posibilitatea de a contribui cu propriile idei pentru dezvoltarea în continuare a conceptului nostru',
                'fr' => 'La possibilité d\'apporter vos propres idées pour le développement de notre concept',
                'es' => 'La posibilidad de aportar sus propias ideas para el desarrollo de nuestro concepto',
            ],
        ],
    ],

    // ============ ANFAHRT ============
    // Missing: en, ru, ro, fr
    'anfahrt' => [
        'titles' => [
            'en' => 'Directions',
            'ru' => 'Как добраться',
            'ro' => 'Indicații',
            'fr' => 'Accès',
        ],
        'meta_descs' => [
            'en' => 'Directions to Schwanenburg Apartments in Panketal - address, parking, check-in, house rules and nearby restaurants.',
            'ru' => 'Как добраться до Schwanenburg Apartments в Панкетале - адрес, парковка, заселение, правила дома и рестораны поблизости.',
            'ro' => 'Indicații către Schwanenburg Apartments din Panketal - adresă, parcare, check-in, regulile casei și restaurante din apropiere.',
            'fr' => 'Comment venir aux Schwanenburg Apartments à Panketal - adresse, parking, enregistrement, règles de la maison et restaurants à proximité.',
        ],
        'replacements' => [
            'Kontakt: Tel.' => ['en' => 'Contact: Phone', 'ru' => 'Контакт: Тел.', 'ro' => 'Contact: Tel.', 'fr' => 'Contact : Tél.'],
            'Bürozeiten der Verwaltung: Montag – Freitag von 9 – 14 h.' => [
                'en' => 'Office hours: Monday – Friday from 9 am – 2 pm.',
                'ru' => 'Часы работы администрации: понедельник – пятница с 9 до 14 ч.',
                'ro' => 'Program de birou: luni – vineri de la 9 – 14.',
                'fr' => 'Heures de bureau : lundi – vendredi de 9h à 14h.',
            ],
            'Bitte nutzen Sie die Eingänge bzw. Autoeinfahrt vom Plan weiter unten.' => [
                'en' => 'Please use the entrances or car entrance from the map below.',
                'ru' => 'Пожалуйста, используйте входы или въезд для автомобилей с плана ниже.',
                'ro' => 'Vă rugăm să folosiți intrările sau intrarea pentru mașini de pe harta de mai jos.',
                'fr' => 'Veuillez utiliser les entrées ou l\'entrée voiture du plan ci-dessous.',
            ],
            'Parken dürfen Sie auf alle Parkplätze die nicht mit einem Schild für jemand anderes reserviert sind, bitte achten Sie auf die Markierung, und belegen nur einen Parkplatz.' => [
                'en' => 'You may park in any parking space that is not reserved for someone else with a sign, please pay attention to the markings and only occupy one parking space.',
                'ru' => 'Вы можете парковаться на любом парковочном месте, которое не зарезервировано для кого-то другого табличкой, пожалуйста, обращайте внимание на разметку и занимайте только одно место.',
                'ro' => 'Puteți parca în orice loc de parcare care nu este rezervat pentru altcineva cu un semn, vă rugăm să fiți atenți la marcaje și să ocupați un singur loc de parcare.',
                'fr' => 'Vous pouvez vous garer sur toutes les places qui ne sont pas réservées par un panneau, veuillez respecter le marquage et n\'occuper qu\'une seule place.',
            ],
            'Falls Sie in den Apartments 30-50 gebucht haben, ist die Anfahrt etwas anders, bitte nutzen Sie die Beschreibung' => [
                'en' => 'If you have booked apartments 30-50, the directions are slightly different, please use the description',
                'ru' => 'Если вы забронировали апартаменты 30-50, маршрут немного отличается, пожалуйста, используйте описание',
                'ro' => 'Dacă ați rezervat apartamentele 30-50, indicațiile sunt ușor diferite, vă rugăm să folosiți descrierea',
                'fr' => 'Si vous avez réservé les appartements 30-50, l\'itinéraire est légèrement différent, veuillez utiliser la description',
            ],
            'Gehen Sie zum gebuchten Zimmer (siehe die Zimmernummer von der Buchungsbestätigung) und entnehmen Sie den Schlüssel aus der Box neben dem Eingang' => [
                'en' => 'Go to your booked room (see the room number from your booking confirmation) and take the key from the box next to the entrance',
                'ru' => 'Пройдите к забронированному номеру (см. номер комнаты в подтверждении бронирования) и возьмите ключ из ящика рядом со входом',
                'ro' => 'Mergeți la camera rezervată (vedeți numărul camerei din confirmarea rezervării) și luați cheia din cutia de lângă intrare',
                'fr' => 'Rendez-vous à votre chambre réservée (voir le numéro dans votre confirmation) et prenez la clé dans le boîtier à côté de l\'entrée',
            ],
            'Entfernen Sie den Plastikschutz - siehe Bild. Entnehmen Sie den Code von Ihrer Buchung, wählen Sie diesen, willkommen!' => [
                'en' => 'Remove the plastic cover - see picture. Take the code from your booking, enter it, welcome!',
                'ru' => 'Снимите пластиковую защиту - см. фото. Возьмите код из вашего бронирования, введите его, добро пожаловать!',
                'ro' => 'Îndepărtați protecția de plastic - vezi imaginea. Luați codul din rezervarea dvs., introduceți-l, bine ați venit!',
                'fr' => 'Retirez la protection en plastique - voir photo. Prenez le code de votre réservation, entrez-le, bienvenue !',
            ],
            'Falls Sie nicht online eingecheckt haben : Bitte füllen Sie das Registrierungsformular aus (im Apartment verfügbar) und schicken mir es zusammen mit einem Foto Ihres Personalausweises/Reisepasses' => [
                'en' => 'If you have not checked in online: Please fill out the registration form (available in the apartment) and send it together with a photo of your ID/passport',
                'ru' => 'Если вы не зарегистрировались онлайн: пожалуйста, заполните регистрационную форму (доступна в апартаментах) и отправьте её вместе с фото вашего паспорта/удостоверения личности',
                'ro' => 'Dacă nu v-ați înregistrat online: vă rugăm să completați formularul de înregistrare (disponibil în apartament) și să-l trimiteți împreună cu o fotografie a actului de identitate/pașaportului',
                'fr' => 'Si vous ne vous êtes pas enregistré en ligne : veuillez remplir le formulaire d\'inscription (disponible dans l\'appartement) et l\'envoyer avec une photo de votre pièce d\'identité/passeport',
            ],
            'per MMS / Whatsapp an:' => ['en' => 'via MMS / WhatsApp to:', 'ru' => 'по MMS / WhatsApp на:', 'ro' => 'prin MMS / WhatsApp la:', 'fr' => 'par MMS / WhatsApp au :'],
            'Wifi/WLAN' => ['en' => 'WiFi', 'ru' => 'WiFi/WLAN', 'ro' => 'WiFi', 'fr' => 'WiFi'],
            'Freies WLAN, z.B.' => ['en' => 'Free WiFi, e.g.', 'ru' => 'Бесплатный WiFi, напр.', 'ro' => 'WiFi gratuit, de ex.', 'fr' => 'WiFi gratuit, p.ex.'],
            'Das Passwort finden Sie im Ordner in Ihrem Apartment' => [
                'en' => 'You can find the password in the folder in your apartment',
                'ru' => 'Пароль вы найдёте в папке в вашем апартаменте',
                'ro' => 'Parola o găsiți în dosarul din apartamentul dvs.',
                'fr' => 'Le mot de passe se trouve dans le classeur de votre appartement',
            ],
            'Bitte nutzen sie die WLAN Verbindung nicht für TV oder Streaming von Filmen, da die Bandbreite dafür nicht ausreicht, und andere Gäste dann das Internet nicht nutzen können' => [
                'en' => 'Please do not use the WiFi connection for TV or film streaming, as the bandwidth is not sufficient and other guests would not be able to use the internet',
                'ru' => 'Пожалуйста, не используйте WiFi для ТВ или потокового видео, так как пропускной способности недостаточно, и другие гости не смогут пользоваться интернетом',
                'ro' => 'Vă rugăm să nu folosiți conexiunea WiFi pentru TV sau streaming de filme, deoarece lățimea de bandă nu este suficientă și alți oaspeți nu ar putea folosi internetul',
                'fr' => 'Veuillez ne pas utiliser le WiFi pour la TV ou le streaming de films, car la bande passante n\'est pas suffisante et les autres clients ne pourraient pas utiliser Internet',
            ],
            'Hausregeln' => ['en' => 'House Rules', 'ru' => 'Правила дома', 'ro' => 'Regulile casei', 'fr' => 'Règlement intérieur'],
            'Nutzen Sie bitte die bereitgestellten Hausschuhe - Betreten der Wohnung ist mit Straßenschuhen nicht erlaubt' => [
                'en' => 'Please use the provided slippers - entering the apartment with outdoor shoes is not allowed',
                'ru' => 'Пожалуйста, используйте предоставленные тапочки - входить в квартиру в уличной обуви запрещено',
                'ro' => 'Vă rugăm să folosiți papucii furnizați - intrarea în apartament cu încălțăminte de stradă nu este permisă',
                'fr' => 'Veuillez utiliser les chaussons fournis - il n\'est pas permis d\'entrer dans l\'appartement avec des chaussures de ville',
            ],
            'Ruhezeiten sind von 22 bis 7 Uhr morgens, bitte nehmen Sie Rücksicht auf die anderen Gäste' => [
                'en' => 'Quiet hours are from 10 pm to 7 am, please be considerate of other guests',
                'ru' => 'Время тишины с 22 до 7 часов утра, пожалуйста, проявляйте уважение к другим гостям',
                'ro' => 'Orele de liniște sunt de la 22 la 7 dimineața, vă rugăm să fiți considerați față de ceilalți oaspeți',
                'fr' => 'Les heures de repos sont de 22h à 7h du matin, veuillez respecter les autres clients',
            ],
            'Die Küche ist sauber zu hinterlassen, der Müll ist aus der Wohnung zu entfernen.' => [
                'en' => 'The kitchen must be left clean, garbage must be removed from the apartment.',
                'ru' => 'Кухню необходимо оставлять чистой, мусор необходимо убрать из квартиры.',
                'ro' => 'Bucătăria trebuie lăsată curată, gunoiul trebuie scos din apartament.',
                'fr' => 'La cuisine doit être laissée propre, les déchets doivent être retirés de l\'appartement.',
            ],
            'Sollte die Küche nicht sauber hinterlassen werden oder der Müll nicht entsorgt sein, sind wir leider gezwungen, eine zusätzliche Reinigungsgebühr von 25-50 € zu berechnen.' => [
                'en' => 'If the kitchen is not left clean or the garbage is not disposed of, we are unfortunately forced to charge an additional cleaning fee of €25-50.',
                'ru' => 'Если кухня не будет оставлена чистой или мусор не будет утилизирован, мы, к сожалению, вынуждены взимать дополнительную плату за уборку в размере 25-50 €.',
                'ro' => 'Dacă bucătăria nu este lăsată curată sau gunoiul nu este eliminat, suntem din păcate nevoiți să percepem o taxă suplimentară de curățenie de 25-50 €.',
                'fr' => 'Si la cuisine n\'est pas laissée propre ou les déchets non évacués, nous sommes malheureusement contraints de facturer des frais de nettoyage supplémentaires de 25 à 50 €.',
            ],
            'Bitte schalten Sie die Heizung tagsüber aus, um Kosten zu sparen.' => [
                'en' => 'Please turn off the heating during the day to save costs.',
                'ru' => 'Пожалуйста, выключайте отопление днём для экономии.',
                'ro' => 'Vă rugăm să opriți încălzirea în timpul zilei pentru a economisi costuri.',
                'fr' => 'Veuillez éteindre le chauffage pendant la journée pour économiser les coûts.',
            ],
            'Lüften im Winter: Lüften Sie bitte die Wohnung mittels "stoßlüften" für 2-3 Minuten, mit weit geöffneten Fenstern, ggf. mit Durchzug von mehreren Fenstern.' => [
                'en' => 'Ventilation in winter: Please ventilate the apartment by "shock ventilation" for 2-3 minutes, with windows wide open, possibly with cross ventilation from multiple windows.',
                'ru' => 'Проветривание зимой: пожалуйста, проветривайте квартиру методом «ударного проветривания» на 2-3 минуты, широко открыв окна, при возможности — сквозным проветриванием.',
                'ro' => 'Ventilare iarna: vă rugăm să ventilați apartamentul prin "ventilare de șoc" timp de 2-3 minute, cu ferestrele larg deschise, eventual cu curent de aer de la mai multe ferestre.',
                'fr' => 'Aération en hiver : veuillez aérer l\'appartement par « aération choc » pendant 2-3 minutes, fenêtres grandes ouvertes, éventuellement avec courant d\'air de plusieurs fenêtres.',
            ],
            'Parken ist kostenlos, bitte parken Sie an den mit "Schwanenburg" gekennzeichneten Parkplätzen' => [
                'en' => 'Parking is free, please park at the spaces marked "Schwanenburg"',
                'ru' => 'Парковка бесплатная, пожалуйста, паркуйтесь на местах, обозначенных "Schwanenburg"',
                'ro' => 'Parcarea este gratuită, vă rugăm să parcați în locurile marcate cu "Schwanenburg"',
                'fr' => 'Le parking est gratuit, veuillez vous garer aux places marquées « Schwanenburg »',
            ],
            'Check-out ist bis um 10 h. Bitte lassen Sie den Schlüssel auf den Tisch in der Wohnung' => [
                'en' => 'Check-out is by 10 am. Please leave the key on the table in the apartment',
                'ru' => 'Выезд до 10:00. Пожалуйста, оставьте ключ на столе в квартире',
                'ro' => 'Check-out-ul este până la ora 10. Vă rugăm să lăsați cheia pe masă în apartament',
                'fr' => 'Le départ est avant 10h. Veuillez laisser la clé sur la table de l\'appartement',
            ],
            'Den Müll können Sie bei den Müllcontainern entsorgen, die sich bei der ersten Autoeinfahrt in der Lindenberger Str. befinden (Siehe Plan). Bitte nutzen Sie die entsprechenden Tonnen (blau: Papier, schwarz: Restmüll, Plastik: gelbe Säcke) zum entsorgen. Falls Sie weitere Mülltüten brauchen, kontaktieren Sie bitte die Verwaltung.' => [
                'en' => 'You can dispose of garbage at the waste containers located at the first car entrance on Lindenberger Str. (See map). Please use the appropriate bins (blue: paper, black: residual waste, plastic: yellow bags). If you need more garbage bags, please contact the management.',
                'ru' => 'Мусор можно выбросить в контейнеры у первого автомобильного въезда на Lindenberger Str. (см. план). Пожалуйста, используйте соответствующие контейнеры (синий: бумага, чёрный: остаточный мусор, пластик: жёлтые мешки). Если вам нужны дополнительные мусорные пакеты, свяжитесь с администрацией.',
                'ro' => 'Puteți arunca gunoiul la containerele de la prima intrare auto pe Lindenberger Str. (Vezi harta). Vă rugăm să folosiți coșurile corespunzătoare (albastru: hârtie, negru: deșeuri reziduale, plastic: saci galbeni). Dacă aveți nevoie de mai multe saci de gunoi, contactați administrația.',
                'fr' => 'Vous pouvez jeter les déchets dans les conteneurs situés à la première entrée voiture sur Lindenberger Str. (Voir plan). Veuillez utiliser les poubelles appropriées (bleu : papier, noir : déchets résiduels, plastique : sacs jaunes). Si vous avez besoin de sacs poubelle supplémentaires, contactez la gestion.',
            ],
            'Rauchen ist nicht erlaubt. Bitte nutzen Sie zum rauchen nur die speziell gekennzeichneten Raucherplätze im Außenbereich.' => [
                'en' => 'Smoking is not allowed. Please only use the specially designated smoking areas outside.',
                'ru' => 'Курение запрещено. Пожалуйста, используйте только специально обозначенные места для курения на улице.',
                'ro' => 'Fumatul nu este permis. Vă rugăm să folosiți doar locurile de fumat special amenajate în exterior.',
                'fr' => 'Il est interdit de fumer. Veuillez utiliser uniquement les zones fumeurs spécialement aménagées à l\'extérieur.',
            ],
            'Haustiere sind nicht erlaubt' => ['en' => 'Pets are not allowed', 'ru' => 'Домашние животные не допускаются', 'ro' => 'Animalele de companie nu sunt permise', 'fr' => 'Les animaux de compagnie ne sont pas autorisés'],
            'Preisliste für weiteren Service' => ['en' => 'Price list for additional services', 'ru' => 'Прайс-лист на дополнительные услуги', 'ro' => 'Lista de prețuri pentru servicii suplimentare', 'fr' => 'Liste des prix pour services supplémentaires'],
            'Waschmaschine:' => ['en' => 'Washing machine:', 'ru' => 'Стиральная машина:', 'ro' => 'Mașină de spălat:', 'fr' => 'Machine à laver :'],
            'Zusätzliche Bettwäsche:' => ['en' => 'Additional bed linen:', 'ru' => 'Дополнительное постельное бельё:', 'ro' => 'Lenjerie de pat suplimentară:', 'fr' => 'Linge de lit supplémentaire :'],
            'Zusätzliches Handtuch:' => ['en' => 'Additional towel:', 'ru' => 'Дополнительное полотенце:', 'ro' => 'Prosop suplimentar:', 'fr' => 'Serviette supplémentaire :'],
            'Zwischenreinigung des Apartments inkl. Bettwäsche und Handtücher: Ab 25.- €' => [
                'en' => 'Interim cleaning of the apartment incl. bed linen and towels: From €25',
                'ru' => 'Промежуточная уборка апартаментов вкл. постельное бельё и полотенца: от 25 €',
                'ro' => 'Curățenie intermediară a apartamentului incl. lenjerie de pat și prosoape: de la 25 €',
                'fr' => 'Nettoyage intermédiaire de l\'appartement incl. linge de lit et serviettes : à partir de 25 €',
            ],
            'für ein kleines Apartment bis 90 € für ein Apartment mit 5 Zimmern.' => [
                'en' => 'for a small apartment, up to €90 for a 5-room apartment.',
                'ru' => 'за маленький апартамент, до 90 € за апартамент с 5 комнатами.',
                'ro' => 'pentru un apartament mic, până la 90 € pentru un apartament cu 5 camere.',
                'fr' => 'pour un petit appartement, jusqu\'à 90 € pour un appartement de 5 pièces.',
            ],
            'Für ein Reinigungsset, zusätzliche Putzmittel, oder einen Staubsauger kontaktieren Sie uns bitte' => [
                'en' => 'For a cleaning set, additional cleaning supplies, or a vacuum cleaner please contact us',
                'ru' => 'Для получения набора для уборки, дополнительных чистящих средств или пылесоса свяжитесь с нами',
                'ro' => 'Pentru un set de curățenie, produse de curățenie suplimentare sau un aspirator vă rugăm să ne contactați',
                'fr' => 'Pour un kit de nettoyage, des produits d\'entretien supplémentaires ou un aspirateur, veuillez nous contacter',
            ],
            'Bus/S-Bahn nach Berlin' => ['en' => 'Bus/S-Bahn to Berlin', 'ru' => 'Автобус/S-Bahn до Берлина', 'ro' => 'Autobuz/S-Bahn spre Berlin', 'fr' => 'Bus/S-Bahn vers Berlin'],
            'Bus: 893 vor dem Hauseingang, zum S-Bahnhof Buch (2,5 km), ca. 10 Minuten' => [
                'en' => 'Bus: 893 in front of the house entrance, to S-Bahn station Buch (2.5 km), approx. 10 minutes',
                'ru' => 'Автобус: 893 перед входом в дом, до станции S-Bahn Buch (2,5 км), ок. 10 минут',
                'ro' => 'Autobuz: 893 în fața intrării, până la stația S-Bahn Buch (2,5 km), cca. 10 minute',
                'fr' => 'Bus : 893 devant l\'entrée, vers la gare S-Bahn Buch (2,5 km), env. 10 minutes',
            ],
            'S2 von Berlin Buch in Richtung Süden (Blankenfelde). z.B. nach Berlin Friedrichstrasse, Brandenburger Tor, 25 Minuten' => [
                'en' => 'S2 from Berlin Buch heading south (Blankenfelde). e.g. to Berlin Friedrichstrasse, Brandenburg Gate, 25 minutes',
                'ru' => 'S2 от Berlin Buch на юг (Blankenfelde). напр. до Berlin Friedrichstrasse, Бранденбургские ворота, 25 минут',
                'ro' => 'S2 de la Berlin Buch spre sud (Blankenfelde). ex. spre Berlin Friedrichstrasse, Poarta Brandenburg, 25 minute',
                'fr' => 'S2 depuis Berlin Buch vers le sud (Blankenfelde). Ex. vers Berlin Friedrichstrasse, Porte de Brandebourg, 25 minutes',
            ],
            'Supermarkt, Bäckerei' => ['en' => 'Supermarket, Bakery', 'ru' => 'Супермаркет, пекарня', 'ro' => 'Supermarket, brutărie', 'fr' => 'Supermarché, boulangerie'],
            'ca. 800 m entfernt' => ['en' => 'approx. 800 m away', 'ru' => 'ок. 800 м', 'ro' => 'cca. 800 m distanță', 'fr' => 'env. 800 m'],
            'Restaurants' => ['en' => 'Restaurants', 'ru' => 'Рестораны', 'ro' => 'Restaurante', 'fr' => 'Restaurants'],
            'Deutsch:' => ['en' => 'German:', 'ru' => 'Немецкая кухня:', 'ro' => 'Germană:', 'fr' => 'Allemand :'],
            'Italienisch:' => ['en' => 'Italian:', 'ru' => 'Итальянская кухня:', 'ro' => 'Italiană:', 'fr' => 'Italien :'],
            'Griechisch:' => ['en' => 'Greek:', 'ru' => 'Греческая кухня:', 'ro' => 'Grecească:', 'fr' => 'Grec :'],
            'Asiatisch:' => ['en' => 'Asian:', 'ru' => 'Азиатская кухня:', 'ro' => 'Asiatic:', 'fr' => 'Asiatique :'],
            'Spaziergänge, Sehenswürdigkeiten' => ['en' => 'Walks, Sights', 'ru' => 'Прогулки, достопримечательности', 'ro' => 'Plimbări, obiective turistice', 'fr' => 'Promenades, curiosités'],
            'Auf der Webseite unter "Ausflüge" finden Sie viele Ausflüge mit gps Routen!' => [
                'en' => 'On our website under "Excursions" you will find many trips with GPS routes!',
                'ru' => 'На нашем сайте в разделе «Экскурсии» вы найдёте множество маршрутов с GPS!',
                'ro' => 'Pe site-ul nostru la secțiunea "Excursii" veți găsi multe trasee cu rute GPS!',
                'fr' => 'Sur notre site web sous « Excursions » vous trouverez de nombreuses balades avec des itinéraires GPS !',
            ],
            'schöner Wanderweg durch Wald und Felder' => ['en' => 'beautiful hiking trail through forests and fields', 'ru' => 'красивая тропа через леса и поля', 'ro' => 'traseu frumos de drumeție prin păduri și câmpuri', 'fr' => 'beau sentier de randonnée à travers forêts et champs'],
            'sehr großer, schöner See, klares Wasser, Strandbad, Restaurant am Nordufer, Imbiss am Südufer' => [
                'en' => 'very large, beautiful lake, clear water, beach, restaurant on the north shore, snack bar on the south shore',
                'ru' => 'очень большое красивое озеро, чистая вода, пляж, ресторан на северном берегу, закусочная на южном',
                'ro' => 'lac foarte mare și frumos, apă limpede, plajă, restaurant pe malul nordic, bufet pe malul sudic',
                'fr' => 'très grand et beau lac, eau claire, plage, restaurant au nord, snack au sud',
            ],
            'schöner See mit Strandbar, mehrere Restaurants' => [
                'en' => 'beautiful lake with beach bar, several restaurants',
                'ru' => 'красивое озеро с пляжным баром, несколько ресторанов',
                'ro' => 'lac frumos cu bar pe plajă, mai multe restaurante',
                'fr' => 'beau lac avec bar de plage, plusieurs restaurants',
            ],
            'alte Stadt mit Steinmauer aus dem the 15. Jahrhundert, Museum, Restaurants, Kino' => [
                'en' => 'old town with stone wall from the 15th century, museum, restaurants, cinema',
                'ru' => 'старый город с каменной стеной XV века, музей, рестораны, кинотеатр',
                'ro' => 'oraș vechi cu zid de piatră din secolul al XV-lea, muzeu, restaurante, cinema',
                'fr' => 'vieille ville avec muraille du XVe siècle, musée, restaurants, cinéma',
            ],
        ],
    ],
];

// Now the actual processing logic:
foreach ($pages_config as $slug => $config) {
    $page = get_page_by_path($slug);
    if (!$page) { echo "NOT FOUND: $slug\n"; continue; }

    $data = get_option("schwanenburg_i18n_" . $slug, []);
    $data["de_hash"] = md5($page->post_title . "||" . $page->post_content);

    foreach ($config['titles'] as $lang => $title) {
        // Skip if already translated
        if (!empty($data[$lang]['content'])) {
            echo "  $slug/$lang: already exists, skipping\n";
            continue;
        }

        // Translate content by str_replace
        $content = $page->post_content;
        foreach ($config['replacements'] as $de => $translations) {
            if (isset($translations[$lang])) {
                $content = str_replace($de, $translations[$lang], $content);
            }
        }

        $data[$lang] = [
            'title' => $title,
            'content' => $content,
            'meta_desc' => $config['meta_descs'][$lang] ?? '',
            'translated_at' => gmdate('c'),
        ];
        echo "  $slug/$lang: OK\n";
    }

    update_option("schwanenburg_i18n_" . $slug, $data, false);
    echo "SAVED: schwanenburg_i18n_$slug\n\n";
}

echo "\nALL DONE.\n";
