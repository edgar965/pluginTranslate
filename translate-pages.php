<?php
header('Content-Type: text/plain; charset=utf-8');
set_time_limit(60);
require_once __DIR__ . '/wp-config.php';
global $wpdb;

// Style block is the same for all pages, kept as-is (not translated)
$styleBlock = '<style>
      .button {<br />      background-color: #20214f;<br />      border: none;<br />      color: white;<br />      text-align: center;<br />      text-decoration-line: none;<br />      display: inline-block;<br />      font-size: 18px;<br />      cursor: pointer;<br />height: 50px;<br />width: 350;<br />border: 2px solid black;</p>
<p>      }<br />    </style>';

// Per-apartment data
$apartments = [
    'ap05' => [
        'num' => '5',
        'photoblocks' => 14,
        'sqm' => 18,
        'de' => [
            'rooms' => '1 Zimmer, Küche, Bad – bis 2 Personen',
            'price' => '65 € / Tag für 1 Person, zuzüglich 45 € Endreinigung',
            'price_label' => 'Preis',
            'location' => 'Das Apartment (18 qm) liegt im Erdgeschoss.',
            'beds' => 'Doppelbett (1,4 m x 2 m)',
            'tv' => '55 Zoll Fernseher&nbsp;',
            'furniture' => 'Kleiderschrank, Tisch, Stühle',
            'meta_desc' => '1-Zimmer Ferienwohnung in Panketal bei Berlin-Buch. Apartment 5: 18 qm, Doppelbett, Küche, Bad. 65 € pro Tag. Ideal für Klinikbesucher.',
        ],
        'en' => [
            'book' => 'Book an apartment',
            'rooms' => '1 room, kitchen, bathroom – up to 2 people',
            'price' => '65 € / day for 1 person, plus 45 € final cleaning fee',
            'price_label' => 'Price',
            'location' => 'The apartment (18 sqm) is located on the ground floor.',
            'amenities' => 'Amenities',
            'beds' => 'Double bed (1.4 m x 2 m)',
            'tv' => '55-inch TV',
            'furniture' => 'Wardrobe, table, chairs',
            'kitchen' => 'Kitchenette: stove (induction), refrigerator',
            'appliances' => 'Microwave, coffee maker, electric kettle',
            'pots' => 'Set of pots, dishes, cutlery',
            'extras' => 'Coffee, sugar, spices',
            'bath' => 'Bathroom (shower, toilet, hair dryer)',
            'meta_desc' => '1-room vacation apartment in Panketal near Berlin-Buch. Apartment 5: 18 sqm, double bed, kitchen, bathroom. 65 € per day. Ideal for clinic visitors.',
        ],
        'pl' => [
            'book' => 'Rezerwacja apartamentu',
            'rooms' => '1 pokój, kuchnia, łazienka – do 2 osób',
            'price' => '65 € / dzień dla 1 osoby, plus 45 € za sprzątanie końcowe',
            'price_label' => 'Cena',
            'location' => 'Apartament (18 m²) znajduje się na parterze.',
            'amenities' => 'Wyposażenie',
            'beds' => 'Łóżko podwójne (1,4 m x 2 m)',
            'tv' => 'Telewizor 55 cali',
            'furniture' => 'Szafa, stół, krzesła',
            'kitchen' => 'Aneks kuchenny: kuchenka (indukcyjna), lodówka',
            'appliances' => 'Kuchenka mikrofalowa, ekspres do kawy, czajnik',
            'pots' => 'Zestaw garnków, naczynia, sztućce',
            'extras' => 'Kawa, cukier, przyprawy',
            'bath' => 'Łazienka (prysznic, WC, suszarka do włosów)',
            'meta_desc' => 'Apartament wakacyjny w Panketal koło Berlin-Buch. Apartament 5: 18 m², łóżko podwójne, kuchnia, łazienka. 65 € dziennie.',
        ],
        'ru' => [
            'book' => 'Забронировать апартаменты',
            'rooms' => '1 комната, кухня, ванная комната – до 2 человек',
            'price' => '65 € / день для 1 человека, плюс 45 € за финальную уборку',
            'price_label' => 'Цена',
            'location' => 'Апартаменты (18 кв. м) находятся на первом этаже.',
            'amenities' => 'Оснащение',
            'beds' => 'Двуспальная кровать (1,4 м x 2 м)',
            'tv' => '55-дюймовый телевизор',
            'furniture' => 'Шкаф для одежды, стол, стулья',
            'kitchen' => 'Кухонный уголок: плита (индукционная), холодильник',
            'appliances' => 'Микроволновая печь, кофеварка, чайник',
            'pots' => 'Набор кастрюль, посуда, столовые приборы',
            'extras' => 'Кофе, сахар, специи',
            'bath' => 'Ванная комната (душ, туалет, фен)',
            'meta_desc' => 'Квартира для отдыха в Панкетале рядом с Берлин-Бух. Апартаменты 5: 18 кв. м, двуспальная кровать, кухня, ванная. 65 € в день.',
        ],
        'ro' => [
            'book' => 'Rezervați un apartament',
            'rooms' => '1 cameră, bucătărie, baie – până la 2 persoane',
            'price' => '65 € / zi pentru 1 persoană, plus 45 € curățenie finală',
            'price_label' => 'Preț',
            'location' => 'Apartamentul (18 mp) este situat la parter.',
            'amenities' => 'Dotări',
            'beds' => 'Pat dublu (1,4 m x 2 m)',
            'tv' => 'Televizor de 55 inch',
            'furniture' => 'Dulap, masă, scaune',
            'kitchen' => 'Bucătărie: aragaz (inducție), frigider',
            'appliances' => 'Cuptor cu microunde, filtru de cafea, ceainic',
            'pots' => 'Set de oale, veselă, tacâmuri',
            'extras' => 'Cafea, zahăr, condimente',
            'bath' => 'Baie (duș, WC, uscător de păr)',
            'meta_desc' => 'Apartament de vacanță în Panketal lângă Berlin-Buch. Apartament 5: 18 mp, pat dublu, bucătărie, baie. 65 € pe zi.',
        ],
        'fr' => [
            'book' => 'Réserver un appartement',
            'rooms' => '1 chambre, cuisine, salle de bain – jusqu\'à 2 personnes',
            'price' => '65 € / jour pour 1 personne, plus 45 € pour le nettoyage final',
            'price_label' => 'Prix',
            'location' => 'L\'appartement (18 m²) est situé au rez-de-chaussée.',
            'amenities' => 'Équipement',
            'beds' => 'Lit double (1,4 m x 2 m)',
            'tv' => 'Télévision 55 pouces',
            'furniture' => 'Armoire, table, chaises',
            'kitchen' => 'Kitchenette : cuisinière (à induction), réfrigérateur',
            'appliances' => 'Micro-ondes, cafetière, bouilloire',
            'pots' => 'Set de casseroles, vaisselle, couverts',
            'extras' => 'Café, sucre, épices',
            'bath' => 'Salle de bain (douche, WC, sèche-cheveux)',
            'meta_desc' => 'Appartement de vacances à Panketal près de Berlin-Buch. Appartement 5 : 18 m², lit double, cuisine, salle de bain. 65 € par jour.',
        ],
        'es' => [
            'book' => 'Reservar apartamento',
            'rooms' => '1 habitación, cocina, baño – hasta 2 personas',
            'price' => '65 € / día para 1 persona, más 45 € de limpieza final',
            'price_label' => 'Precio',
            'location' => 'El apartamento (18 m²) se encuentra en la planta baja.',
            'amenities' => 'Equipamiento',
            'beds' => 'Cama doble (1,4 m x 2 m)',
            'tv' => 'Televisor de 55 pulgadas',
            'furniture' => 'Armario, mesa, sillas',
            'kitchen' => 'Cocina americana: fogones (inducción), nevera',
            'appliances' => 'Microondas, cafetera, hervidor de agua',
            'pots' => 'Juego de ollas, vajilla, cubertería',
            'extras' => 'Café, azúcar, especias',
            'bath' => 'Cuarto de baño (ducha, WC, secador de pelo)',
            'meta_desc' => 'Apartamento vacacional en Panketal cerca de Berlín-Buch. Apartamento 5: 18 m², cama doble, cocina, baño. 65 € por día.',
        ],
    ],
    'ap12' => [
        'num' => '12',
        'photoblocks' => 29,
        'sqm' => 24,
        'de' => [
            'rooms' => '1 Zimmer, Küche, Bad – bis 2 Personen',
            'price' => 'Ab 55 € / Tag für 1 Person, zuzüglich 45 € Endreinigung',
            'price_label' => 'Preis',
            'location' => 'Das Apartment (24 qm) liegt im Erdgeschoss.',
            'beds' => '2 Einzelbetten (0,9 m x 2 m)',
            'tv' => '55 Zoll Fernseher&nbsp;',
            'furniture' => 'Kleiderschrank, Tisch, Stühle',
            'meta_desc' => '1-Zimmer Ferienwohnung in Panketal bei Berlin-Buch. Apartment 12: 24 qm, 2 Einzelbetten, Küche, Bad. Ab 55 € pro Tag.',
        ],
        'en' => [
            'book' => 'Book an apartment',
            'rooms' => '1 room, kitchen, bathroom – up to 2 people',
            'price' => 'From 55 € / day for 1 person, plus 45 € final cleaning fee',
            'price_label' => 'Price',
            'location' => 'The apartment (24 sqm) is located on the ground floor.',
            'amenities' => 'Amenities',
            'beds' => '2 single beds (0.9 m x 2 m)',
            'tv' => '55-inch TV',
            'furniture' => 'Wardrobe, table, chairs',
            'kitchen' => 'Kitchenette: stove (induction), refrigerator',
            'appliances' => 'Microwave, coffee maker, electric kettle',
            'pots' => 'Set of pots, dishes, cutlery',
            'extras' => 'Coffee, sugar, spices',
            'bath' => 'Bathroom (shower, toilet, hair dryer)',
            'meta_desc' => '1-room vacation apartment in Panketal near Berlin-Buch. Apartment 12: 24 sqm, 2 single beds, kitchen, bathroom. From 55 € per day.',
        ],
        'pl' => [
            'book' => 'Rezerwacja apartamentu',
            'rooms' => '1 pokój, kuchnia, łazienka – do 2 osób',
            'price' => 'Od 55 € / dzień dla 1 osoby, plus 45 € za sprzątanie końcowe',
            'price_label' => 'Cena',
            'location' => 'Apartament (24 m²) znajduje się na parterze.',
            'amenities' => 'Wyposażenie',
            'beds' => '2 łóżka pojedyncze (0,9 m x 2 m)',
            'tv' => 'Telewizor 55 cali',
            'furniture' => 'Szafa, stół, krzesła',
            'kitchen' => 'Aneks kuchenny: kuchenka (indukcyjna), lodówka',
            'appliances' => 'Kuchenka mikrofalowa, ekspres do kawy, czajnik',
            'pots' => 'Zestaw garnków, naczynia, sztućce',
            'extras' => 'Kawa, cukier, przyprawy',
            'bath' => 'Łazienka (prysznic, WC, suszarka do włosów)',
            'meta_desc' => 'Apartament wakacyjny w Panketal koło Berlin-Buch. Apartament 12: 24 m², 2 łóżka pojedyncze, kuchnia, łazienka. Od 55 € dziennie.',
        ],
        'ru' => [
            'book' => 'Забронировать апартаменты',
            'rooms' => '1 комната, кухня, ванная комната – до 2 человек',
            'price' => 'От 55 € / день для 1 человека, плюс 45 € за финальную уборку',
            'price_label' => 'Цена',
            'location' => 'Апартаменты (24 кв. м) находятся на первом этаже.',
            'amenities' => 'Оснащение',
            'beds' => '2 односпальные кровати (0,9 м x 2 м)',
            'tv' => '55-дюймовый телевизор',
            'furniture' => 'Шкаф для одежды, стол, стулья',
            'kitchen' => 'Кухонный уголок: плита (индукционная), холодильник',
            'appliances' => 'Микроволновая печь, кофеварка, чайник',
            'pots' => 'Набор кастрюль, посуда, столовые приборы',
            'extras' => 'Кофе, сахар, специи',
            'bath' => 'Ванная комната (душ, туалет, фен)',
            'meta_desc' => 'Квартира для отдыха в Панкетале рядом с Берлин-Бух. Апартаменты 12: 24 кв. м, 2 односпальные кровати, кухня, ванная. От 55 € в день.',
        ],
        'ro' => [
            'book' => 'Rezervați un apartament',
            'rooms' => '1 cameră, bucătărie, baie – până la 2 persoane',
            'price' => 'De la 55 € / zi pentru 1 persoană, plus 45 € curățenie finală',
            'price_label' => 'Preț',
            'location' => 'Apartamentul (24 mp) este situat la parter.',
            'amenities' => 'Dotări',
            'beds' => '2 paturi single (0,9 m x 2 m)',
            'tv' => 'Televizor de 55 inch',
            'furniture' => 'Dulap, masă, scaune',
            'kitchen' => 'Bucătărie: aragaz (inducție), frigider',
            'appliances' => 'Cuptor cu microunde, filtru de cafea, ceainic',
            'pots' => 'Set de oale, veselă, tacâmuri',
            'extras' => 'Cafea, zahăr, condimente',
            'bath' => 'Baie (duș, WC, uscător de păr)',
            'meta_desc' => 'Apartament de vacanță în Panketal lângă Berlin-Buch. Apartament 12: 24 mp, 2 paturi single, bucătărie, baie. De la 55 € pe zi.',
        ],
        'fr' => [
            'book' => 'Réserver un appartement',
            'rooms' => '1 chambre, cuisine, salle de bain – jusqu\'à 2 personnes',
            'price' => 'À partir de 55 € / jour pour 1 personne, plus 45 € pour le nettoyage final',
            'price_label' => 'Prix',
            'location' => 'L\'appartement (24 m²) est situé au rez-de-chaussée.',
            'amenities' => 'Équipement',
            'beds' => '2 lits simples (0,9 m x 2 m)',
            'tv' => 'Télévision 55 pouces',
            'furniture' => 'Armoire, table, chaises',
            'kitchen' => 'Kitchenette : cuisinière (à induction), réfrigérateur',
            'appliances' => 'Micro-ondes, cafetière, bouilloire',
            'pots' => 'Set de casseroles, vaisselle, couverts',
            'extras' => 'Café, sucre, épices',
            'bath' => 'Salle de bain (douche, WC, sèche-cheveux)',
            'meta_desc' => 'Appartement de vacances à Panketal près de Berlin-Buch. Appartement 12 : 24 m², 2 lits simples, cuisine, salle de bain. À partir de 55 € par jour.',
        ],
        'es' => [
            'book' => 'Reservar apartamento',
            'rooms' => '1 habitación, cocina, baño – hasta 2 personas',
            'price' => 'Desde 55 € / día para 1 persona, más 45 € de limpieza final',
            'price_label' => 'Precio',
            'location' => 'El apartamento (24 m²) se encuentra en la planta baja.',
            'amenities' => 'Equipamiento',
            'beds' => '2 camas individuales (0,9 m x 2 m)',
            'tv' => 'Televisor de 55 pulgadas',
            'furniture' => 'Armario, mesa, sillas',
            'kitchen' => 'Cocina americana: fogones (inducción), nevera',
            'appliances' => 'Microondas, cafetera, hervidor de agua',
            'pots' => 'Juego de ollas, vajilla, cubertería',
            'extras' => 'Café, azúcar, especias',
            'bath' => 'Cuarto de baño (ducha, WC, secador de pelo)',
            'meta_desc' => 'Apartamento vacacional en Panketal cerca de Berlín-Buch. Apartamento 12: 24 m², 2 camas individuales, cocina, baño. Desde 55 € por día.',
        ],
    ],
    'ap15' => [
        'num' => '15',
        'photoblocks' => 46,
        'sqm' => 18,
        'de' => [
            'rooms' => '1 Zimmer, Küche, Bad – bis 1 Person',
            'price' => 'Ab 55 € / Tag für 1 Person, zuzüglich 45 € Endreinigung',
            'price_label' => 'Preis',
            'location' => 'Das Apartment (18 qm) liegt im Erdgeschoss.',
            'beds' => '1 Einzelbett (0,9 m x 2 m)',
            'tv' => '50 Zoll Fernseher&nbsp;',
            'furniture' => 'Kleiderschrank, Tisch, Stuhl',
            'meta_desc' => '1-Zimmer Ferienwohnung in Panketal bei Berlin-Buch. Apartment 15: 18 qm, Einzelbett, Küche, Bad. Ab 55 € pro Tag.',
        ],
        'en' => [
            'book' => 'Book an apartment',
            'rooms' => '1 room, kitchen, bathroom – up to 1 person',
            'price' => 'From 55 € / day for 1 person, plus 45 € final cleaning fee',
            'price_label' => 'Price',
            'location' => 'The apartment (18 sqm) is located on the ground floor.',
            'amenities' => 'Amenities',
            'beds' => '1 single bed (0.9 m x 2 m)',
            'tv' => '50-inch TV',
            'furniture' => 'Wardrobe, table, chair',
            'kitchen' => 'Kitchenette: stove (induction), refrigerator',
            'appliances' => 'Microwave, coffee maker, electric kettle',
            'pots' => 'Set of pots, dishes, cutlery',
            'extras' => 'Coffee, sugar, spices',
            'bath' => 'Bathroom (shower, toilet, hair dryer)',
            'meta_desc' => '1-room vacation apartment in Panketal near Berlin-Buch. Apartment 15: 18 sqm, single bed, kitchen, bathroom. From 55 € per day.',
        ],
        'pl' => [
            'book' => 'Rezerwacja apartamentu',
            'rooms' => '1 pokój, kuchnia, łazienka – do 1 osoby',
            'price' => 'Od 55 € / dzień dla 1 osoby, plus 45 € za sprzątanie końcowe',
            'price_label' => 'Cena',
            'location' => 'Apartament (18 m²) znajduje się na parterze.',
            'amenities' => 'Wyposażenie',
            'beds' => '1 łóżko pojedyncze (0,9 m x 2 m)',
            'tv' => 'Telewizor 50 cali',
            'furniture' => 'Szafa, stół, krzesło',
            'kitchen' => 'Aneks kuchenny: kuchenka (indukcyjna), lodówka',
            'appliances' => 'Kuchenka mikrofalowa, ekspres do kawy, czajnik',
            'pots' => 'Zestaw garnków, naczynia, sztućce',
            'extras' => 'Kawa, cukier, przyprawy',
            'bath' => 'Łazienka (prysznic, WC, suszarka do włosów)',
            'meta_desc' => 'Apartament wakacyjny w Panketal koło Berlin-Buch. Apartament 15: 18 m², łóżko pojedyncze, kuchnia, łazienka. Od 55 € dziennie.',
        ],
        'ru' => [
            'book' => 'Забронировать апартаменты',
            'rooms' => '1 комната, кухня, ванная комната – до 1 человека',
            'price' => 'От 55 € / день для 1 человека, плюс 45 € за финальную уборку',
            'price_label' => 'Цена',
            'location' => 'Апартаменты (18 кв. м) находятся на первом этаже.',
            'amenities' => 'Оснащение',
            'beds' => '1 односпальная кровать (0,9 м x 2 м)',
            'tv' => '50-дюймовый телевизор',
            'furniture' => 'Шкаф для одежды, стол, стул',
            'kitchen' => 'Кухонный уголок: плита (индукционная), холодильник',
            'appliances' => 'Микроволновая печь, кофеварка, чайник',
            'pots' => 'Набор кастрюль, посуда, столовые приборы',
            'extras' => 'Кофе, сахар, специи',
            'bath' => 'Ванная комната (душ, туалет, фен)',
            'meta_desc' => 'Квартира для отдыха в Панкетале рядом с Берлин-Бух. Апартаменты 15: 18 кв. м, односпальная кровать, кухня, ванная. От 55 € в день.',
        ],
        'ro' => [
            'book' => 'Rezervați un apartament',
            'rooms' => '1 cameră, bucătărie, baie – până la 1 persoană',
            'price' => 'De la 55 € / zi pentru 1 persoană, plus 45 € curățenie finală',
            'price_label' => 'Preț',
            'location' => 'Apartamentul (18 mp) este situat la parter.',
            'amenities' => 'Dotări',
            'beds' => '1 pat single (0,9 m x 2 m)',
            'tv' => 'Televizor de 50 inch',
            'furniture' => 'Dulap, masă, scaun',
            'kitchen' => 'Bucătărie: aragaz (inducție), frigider',
            'appliances' => 'Cuptor cu microunde, filtru de cafea, ceainic',
            'pots' => 'Set de oale, veselă, tacâmuri',
            'extras' => 'Cafea, zahăr, condimente',
            'bath' => 'Baie (duș, WC, uscător de păr)',
            'meta_desc' => 'Apartament de vacanță în Panketal lângă Berlin-Buch. Apartament 15: 18 mp, pat single, bucătărie, baie. De la 55 € pe zi.',
        ],
        'fr' => [
            'book' => 'Réserver un appartement',
            'rooms' => '1 chambre, cuisine, salle de bain – jusqu\'à 1 personne',
            'price' => 'À partir de 55 € / jour pour 1 personne, plus 45 € pour le nettoyage final',
            'price_label' => 'Prix',
            'location' => 'L\'appartement (18 m²) est situé au rez-de-chaussée.',
            'amenities' => 'Équipement',
            'beds' => '1 lit simple (0,9 m x 2 m)',
            'tv' => 'Télévision 50 pouces',
            'furniture' => 'Armoire, table, chaise',
            'kitchen' => 'Kitchenette : cuisinière (à induction), réfrigérateur',
            'appliances' => 'Micro-ondes, cafetière, bouilloire',
            'pots' => 'Set de casseroles, vaisselle, couverts',
            'extras' => 'Café, sucre, épices',
            'bath' => 'Salle de bain (douche, WC, sèche-cheveux)',
            'meta_desc' => 'Appartement de vacances à Panketal près de Berlin-Buch. Appartement 15 : 18 m², lit simple, cuisine, salle de bain. À partir de 55 € par jour.',
        ],
        'es' => [
            'book' => 'Reservar apartamento',
            'rooms' => '1 habitación, cocina, baño – hasta 1 persona',
            'price' => 'Desde 55 € / día para 1 persona, más 45 € de limpieza final',
            'price_label' => 'Precio',
            'location' => 'El apartamento (18 m²) se encuentra en la planta baja.',
            'amenities' => 'Equipamiento',
            'beds' => '1 cama individual (0,9 m x 2 m)',
            'tv' => 'Televisor de 50 pulgadas',
            'furniture' => 'Armario, mesa, silla',
            'kitchen' => 'Cocina americana: fogones (inducción), nevera',
            'appliances' => 'Microondas, cafetera, hervidor de agua',
            'pots' => 'Juego de ollas, vajilla, cubertería',
            'extras' => 'Café, azúcar, especias',
            'bath' => 'Cuarto de baño (ducha, WC, secador de pelo)',
            'meta_desc' => 'Apartamento vacacional en Panketal cerca de Berlín-Buch. Apartamento 15: 18 m², cama individual, cocina, baño. Desde 55 € por día.',
        ],
    ],
    'ap19' => [
        'num' => '19',
        'photoblocks' => 50,
        'sqm' => 27,
        'de' => [
            'rooms' => '1 Zimmer, Küche, Bad – bis 3 Personen',
            'price' => 'Ab 90 € / Tag für 2 Personen, zuzüglich 55 € Endreinigung',
            'price_label' => 'Kosten',
            'location' => 'Das Apartment (27 qm) liegt im Erdgeschoss.',
            'beds' => "Zwei Einzelbetten (0,9 m x 2 m),&nbsp;\nSchlafcouch (1,4 m x 2 m)",
            'tv' => '55 Zoll Fernseher',
            'furniture' => 'Kleiderschrank, Esstisch, Stühle',
            'meta_desc' => '1-Zimmer Ferienwohnung in Panketal bei Berlin-Buch. Apartment 19: 27 qm, bis 3 Personen, Küche, Bad. Ab 90 € pro Tag.',
        ],
        'en' => [
            'book' => 'Book an apartment',
            'rooms' => '1 room, kitchen, bathroom – up to 3 people',
            'price' => 'From 90 € / day for 2 people, plus 55 € final cleaning fee',
            'price_label' => 'Price',
            'location' => 'The apartment (27 sqm) is located on the ground floor.',
            'amenities' => 'Amenities',
            'beds' => "Two single beds (0.9 m x 2 m),&nbsp;\nSofa bed (1.4 m x 2 m)",
            'tv' => '55-inch TV',
            'furniture' => 'Wardrobe, dining table, chairs',
            'kitchen' => 'Kitchenette: stove (induction), refrigerator',
            'appliances' => 'Microwave, coffee maker, electric kettle',
            'pots' => 'Set of pots, dishes, cutlery',
            'extras' => 'Coffee, sugar, spices',
            'bath' => 'Bathroom (shower, toilet, hair dryer)',
            'meta_desc' => '1-room vacation apartment in Panketal near Berlin-Buch. Apartment 19: 27 sqm, up to 3 people, kitchen, bathroom. From 90 € per day.',
        ],
        'pl' => [
            'book' => 'Rezerwacja apartamentu',
            'rooms' => '1 pokój, kuchnia, łazienka – do 3 osób',
            'price' => 'Od 90 € / dzień dla 2 osób, plus 55 € za sprzątanie końcowe',
            'price_label' => 'Cena',
            'location' => 'Apartament (27 m²) znajduje się na parterze.',
            'amenities' => 'Wyposażenie',
            'beds' => "Dwa łóżka pojedyncze (0,9 m x 2 m),&nbsp;\nSofa rozkładana (1,4 m x 2 m)",
            'tv' => 'Telewizor 55 cali',
            'furniture' => 'Szafa, stół jadalny, krzesła',
            'kitchen' => 'Aneks kuchenny: kuchenka (indukcyjna), lodówka',
            'appliances' => 'Kuchenka mikrofalowa, ekspres do kawy, czajnik',
            'pots' => 'Zestaw garnków, naczynia, sztućce',
            'extras' => 'Kawa, cukier, przyprawy',
            'bath' => 'Łazienka (prysznic, WC, suszarka do włosów)',
            'meta_desc' => 'Apartament wakacyjny w Panketal koło Berlin-Buch. Apartament 19: 27 m², do 3 osób, kuchnia, łazienka. Od 90 € dziennie.',
        ],
        'ru' => [
            'book' => 'Забронировать апартаменты',
            'rooms' => '1 комната, кухня, ванная комната – до 3 человек',
            'price' => 'От 90 € / день для 2 человек, плюс 55 € за финальную уборку',
            'price_label' => 'Цена',
            'location' => 'Апартаменты (27 кв. м) находятся на первом этаже.',
            'amenities' => 'Оснащение',
            'beds' => "Две односпальные кровати (0,9 м x 2 м),&nbsp;\nДиван-кровать (1,4 м x 2 м)",
            'tv' => '55-дюймовый телевизор',
            'furniture' => 'Шкаф для одежды, обеденный стол, стулья',
            'kitchen' => 'Кухонный уголок: плита (индукционная), холодильник',
            'appliances' => 'Микроволновая печь, кофеварка, чайник',
            'pots' => 'Набор кастрюль, посуда, столовые приборы',
            'extras' => 'Кофе, сахар, специи',
            'bath' => 'Ванная комната (душ, туалет, фен)',
            'meta_desc' => 'Квартира для отдыха в Панкетале рядом с Берлин-Бух. Апартаменты 19: 27 кв. м, до 3 человек, кухня, ванная. От 90 € в день.',
        ],
        'ro' => [
            'book' => 'Rezervați un apartament',
            'rooms' => '1 cameră, bucătărie, baie – până la 3 persoane',
            'price' => 'De la 90 € / zi pentru 2 persoane, plus 55 € curățenie finală',
            'price_label' => 'Preț',
            'location' => 'Apartamentul (27 mp) este situat la parter.',
            'amenities' => 'Dotări',
            'beds' => "Două paturi single (0,9 m x 2 m),&nbsp;\nCanapea extensibilă (1,4 m x 2 m)",
            'tv' => 'Televizor de 55 inch',
            'furniture' => 'Dulap, masă de sufragerie, scaune',
            'kitchen' => 'Bucătărie: aragaz (inducție), frigider',
            'appliances' => 'Cuptor cu microunde, filtru de cafea, ceainic',
            'pots' => 'Set de oale, veselă, tacâmuri',
            'extras' => 'Cafea, zahăr, condimente',
            'bath' => 'Baie (duș, WC, uscător de păr)',
            'meta_desc' => 'Apartament de vacanță în Panketal lângă Berlin-Buch. Apartament 19: 27 mp, până la 3 persoane, bucătărie, baie. De la 90 € pe zi.',
        ],
        'fr' => [
            'book' => 'Réserver un appartement',
            'rooms' => '1 chambre, cuisine, salle de bain – jusqu\'à 3 personnes',
            'price' => 'À partir de 90 € / jour pour 2 personnes, plus 55 € pour le nettoyage final',
            'price_label' => 'Prix',
            'location' => 'L\'appartement (27 m²) est situé au rez-de-chaussée.',
            'amenities' => 'Équipement',
            'beds' => "Deux lits simples (0,9 m x 2 m),&nbsp;\nCanapé-lit (1,4 m x 2 m)",
            'tv' => 'Télévision 55 pouces',
            'furniture' => 'Armoire, table à manger, chaises',
            'kitchen' => 'Kitchenette : cuisinière (à induction), réfrigérateur',
            'appliances' => 'Micro-ondes, cafetière, bouilloire',
            'pots' => 'Set de casseroles, vaisselle, couverts',
            'extras' => 'Café, sucre, épices',
            'bath' => 'Salle de bain (douche, WC, sèche-cheveux)',
            'meta_desc' => 'Appartement de vacances à Panketal près de Berlin-Buch. Appartement 19 : 27 m², jusqu\'à 3 personnes, cuisine, salle de bain. À partir de 90 € par jour.',
        ],
        'es' => [
            'book' => 'Reservar apartamento',
            'rooms' => '1 habitación, cocina, baño – hasta 3 personas',
            'price' => 'Desde 90 € / día para 2 personas, más 55 € de limpieza final',
            'price_label' => 'Precio',
            'location' => 'El apartamento (27 m²) se encuentra en la planta baja.',
            'amenities' => 'Equipamiento',
            'beds' => "Dos camas individuales (0,9 m x 2 m),&nbsp;\nSofá cama (1,4 m x 2 m)",
            'tv' => 'Televisor de 55 pulgadas',
            'furniture' => 'Armario, mesa de comedor, sillas',
            'kitchen' => 'Cocina americana: fogones (inducción), nevera',
            'appliances' => 'Microondas, cafetera, hervidor de agua',
            'pots' => 'Juego de ollas, vajilla, cubertería',
            'extras' => 'Café, azúcar, especias',
            'bath' => 'Cuarto de baño (ducha, WC, secador de pelo)',
            'meta_desc' => 'Apartamento vacacional en Panketal cerca de Berlín-Buch. Apartamento 19: 27 m², hasta 3 personas, cocina, baño. Desde 90 € por día.',
        ],
    ],
];

// Apartment name translations
$aptWord = [
    'en' => 'Apartment', 'pl' => 'Apartament', 'ru' => 'Апартаменты',
    'ro' => 'Apartament', 'fr' => 'Appartement', 'es' => 'Apartamento',
];

// Build content from template (matches existing ap02 format)
function buildContent($styleBlock, $ap, $lang, $aptWord) {
    $d = $ap[$lang];
    $num = $ap['num'];
    $pb = $ap['photoblocks'];
    $aName = ($aptWord[$lang] ?? 'Apartment') . " $num";

    // For ap19 German original, photoblocks is wrapped in span
    $photoblock = "[photoblocks id=$pb]";

    $content = $styleBlock . "\n";
    $content .= '<p style="text-align: center;"><a class="button" href="https://beds24.com/booking.php?checkin=&amp;checkout=&amp;propid=144186" target="_blank" rel="noopener">' . $d['book'] . '</a></p>' . "\n";
    $content .= '<span style="font-size: 14pt;"><strong><span style="color: #ab052b;"><span style="color: #ab052b; font-size: 18pt;">' . $aName . '</span>' . "\n";
    $content .= '<span style="color: #000000;">' . $d['rooms'] . "\n";
    $content .= '</span></span></strong></span><span style="color: #000000;">' . $photoblock . "\n";
    $content .= '</span><strong><span style="color: #a90c2e;">' . $d['price_label'] . '</span>' . "\n";
    $content .= '</strong>' . $d['price'] . "\n\n";
    $content .= '<strong><span style="color: #800000;"><span style="color: #a90c2e;">' . ($lang === 'en' ? 'Location' : ($lang === 'pl' ? 'Lokalizacja' : ($lang === 'ru' ? 'Расположение' : ($lang === 'ro' ? 'Locație' : ($lang === 'fr' ? 'Emplacement' : 'Ubicación'))))) . '</span>' . "\n";
    $content .= '</span></strong>' . $d['location'] . "\n\n";
    $content .= '<span style="color: #800000;"><strong><span style="color: #a90c2e;">' . $d['amenities'] . '</span>' . "\n";
    $content .= '</strong></span>' . $d['beds'] . "\n";
    $content .= $d['tv'] . "\n";
    $content .= $d['furniture'] . "\n";
    $content .= $d['kitchen'] . "\n";
    $content .= $d['appliances'] . "\n";
    $content .= $d['pots'] . "\n";
    $content .= $d['extras'] . "\n";
    $content .= $d['bath'] . "\n\n";
    $content .= '[maxbutton id="2" ]';

    return $content;
}

$langs = ['en', 'pl', 'ru', 'ro', 'fr', 'es'];

foreach ($apartments as $slug => $ap) {
    echo "=== $slug ===\n";

    // Get German content for hash
    $page = $wpdb->get_row($wpdb->prepare(
        "SELECT post_content FROM {$wpdb->posts} WHERE post_name = %s AND post_status = 'publish'", $slug
    ));

    $translations = [
        'de_hash' => md5($page->post_content),
    ];

    foreach ($langs as $lang) {
        $content = buildContent($styleBlock, $ap, $lang, $aptWord);
        $translations[$lang] = [
            'title' => $slug,
            'content' => $content,
            'meta_desc' => $ap[$lang]['meta_desc'],
            'translated_at' => gmdate('c'),
        ];
        echo "  $lang: " . strlen($content) . " chars\n";
    }

    update_option("schwanenburg_i18n_{$slug}", $translations, false);
    echo "  Saved!\n";
}

// Flush cache
$cacheDir = __DIR__ . '/wp-content/cache/page_enhanced/schwanenburg.de';
if (is_dir($cacheDir)) {
    shell_exec("rm -rf " . escapeshellarg($cacheDir));
    echo "\nCache flushed\n";
}

echo "\n=== Done! 4 pages × 6 languages = 24 translations created ===\n";
