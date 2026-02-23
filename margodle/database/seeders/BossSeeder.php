<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BossSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bosses')->insert([

            // ================= TYTANI =================
            [
                'name' => 'Dziewicza Orlica',
                'rank' => 'tytan',
                'level' => 51,
                'location' => 'Migotliwa Pieczara',
                'region' => 'Ithan',
                'profession' => 'Mag',
                'element' => 'Błyskawice',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/dziewicza_orlica.gif',
            ],
            [
                'name' => 'Zabójczy Królik',
                'rank' => 'tytan',
                'level' => 70,
                'location' => 'Grota Caerbannoga',
                'region' => 'Mythar',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/zabojczy_krolik.gif',

            ],
            [
                'name' => 'Renegat Baulus',
                'rank' => 'tytan',
                'level' => 101,
                'location' => 'Bandyckie Chowisko',
                'region' => 'Thuzal',
                'profession' => 'Łowca',
                'element' => 'Trucizna',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/renegat_baulus.gif',

            ],
            [
                'name' => 'Piekielny Arcymag',
                'rank' => 'tytan',
                'level' => 131,
                'location' => 'Wulkan Politraki',
                'region' => 'Tuzmer',
                'profession' => 'Mag',
                'element' => 'ogień',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/archdemon.gif',
            ],
            [
                'name' => 'Versus Zoons',
                'rank' => 'tytan',
                'level' => 154,
                'location' => 'Goblińskie lokum',
                'region' => 'Werbin',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/versus-zoons.gif',
            ],
            [
                'name' => 'Łowczyni Wspomnień',
                'rank' => 'tytan',
                'level' => 177,
                'location' => 'Źródło Wspomnień',
                'region' => 'Thuzal',
                'profession' => 'Łowca',
                'element' => 'Trucizna',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/lowcz-wspo-driady.gif',

            ],
            [
                'name' => 'Przyzywacz Demonów',
                'rank' => 'tytan',
                'level' => 204,
                'location' => 'Komnata Krwawych Obrzędów',
                'region' => 'Nithal',
                'profession' => 'Mag',
                'element' => 'ogień',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/przyz_demon_sekta.gif',

            ],
            [
                'name' => 'Maddok Magua',
                'rank' => 'tytan',
                'level' => 231,
                'location' => 'Nora Jaszczurzych Koszmarów',
                'region' => 'Thuzal',
                'profession' => 'Tropiciel',
                'element' => 'Fizyczny + Błyskawice',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/maddok_magua-1a.gif',

            ],
            [
                'name' => 'Tezcatlipoca',
                'rank' => 'tytan',
                'level' => 258,
                'location' => 'Teotihuacan',
                'region' => 'Mythar',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/tezcatlipoca.gif',

            ],
            [
                'name' => 'Barbatos Smoczy Strażnik',
                'rank' => 'tytan',
                'level' => 285,
                'location' => 'Sala Zrujnowanej Świątyni',
                'region' => 'Tuzmer',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/hebrehoth_smokoludzie.gif',

            ],
            [
                'name' => 'Tanroth',
                'rank' => 'tytan',
                'level' => 300,
                'location' => 'Sala Tronowa',
                'region' => 'Thuzal',
                'profession' => 'Paladyn',
                'element' => 'Fizyczny + Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/tyt/ice_king.gif',

            ],

            // ================= HEROSI =================
            [
                'name' => 'Domina Ecclesiae',
                'rank' => 'heros',
                'level' => 21,
                'location' => 'Stare Ruiny, Orla Grań',
                'region' => 'Torneg',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/domina.gif',

            ],
            [
                'name' => 'Mietek Żul',
                'rank' => 'heros',
                'level' => 25,
                'location' => 'Stare Ruiny, Orla Grań',
                'region' => 'Ithan, Torneg, Eder',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/zulek.gif',

            ],
            [
                'name' => 'Mroczny Patryk',
                'rank' => 'heros',
                'level' => 35,
                'location' => 'Dolina Rozbójników, Las Goblinów, Pagórki Łupieżców',
                'region' => 'Torneg, Eder',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/bardzozlypatryk.gif',

            ],
            [
                'name' => 'Karmazynowy Mściciel',
                'rank' => 'heros',
                'level' => 45,
                'location' => 'Fort Eder, Legowisko Wilczej Hordy, Skarpiska Tolloków',
                'region' => 'Eder',
                'profession' => 'Mag',
                'element' => 'Ogień',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/gnom_msciciel.gif',

            ],
            [
                'name' => 'Złodziej',
                'rank' => 'heros',
                'level' => 51,
                'location' => 'Eder, Fort Eder',
                'region' => 'Eder',
                'profession' => 'Łowca',
                'element' => 'Trucizna',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/zlodziej.gif',

            ],
            [
                'name' => 'Zły Przewodnik',
                'rank' => 'heros',
                'level' => 63,
                'location' => 'Uroczysko, Zapomniany Szlak',
                'region' => 'Ithan',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/mnich-zly2.gif',

            ],
            [
                'name' => 'Opętany Paladyn',
                'rank' => 'heros',
                'level' => 74,
                'location' => 'Andarum Ilami, Skały Mroźnych Śpiewów',
                'region' => 'Ithan',
                'profession' => 'Paladyn',
                'element' => 'Fizyczny + Błyskawice',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/opetanypaladyn02.gif',

            ],
            [
                'name' => 'Piekielny Kościej',
                'rank' => 'heros',
                'level' => 85,
                'location' => 'Labirynt Margorii, Wylęgarnia Choukkerów',
                'region' => 'Ithan',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/piekielny_kosciej.gif',

            ],
            [
                'name' => 'Koziec Mąciciel Ścieżek',
                'rank' => 'heros',
                'level' => 94,
                'location' => 'Sosnowe Odludzie, Wzgórze Płaczek',
                'region' => 'Mythar',
                'profession' => 'Mag',
                'element' => 'Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/koziec_maciciel_sciezek.gif',

            ],
            [
                'name' => 'Kochanka Nocy',
                'rank' => 'heros',
                'level' => 102,
                'location' => 'Złowrogie Bagna, Iglaste Ścieżki',
                'region' => 'Mythar',
                'profession' => 'Mag',
                'element' => 'Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/kochanka-nocy.gif',

            ],
            [
                'name' => 'Książę Kasim',
                'rank' => 'heros',
                'level' => 116,
                'location' => 'Płaskowyż Arpan, Ciche Rumowiska',
                'region' => 'Thuzal',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/ksiaze-kasim.gif',

            ],
            [
                'name' => 'Święty Braciszek',
                'rank' => 'heros',
                'level' => 123,
                'location' => 'Agia Triada, Wyspa Rem',
                'region' => 'Nithal, Tuzmer',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/sw_braciszek.gif',

            ],
            [
                'name' => 'Złoty Roger',
                'rank' => 'heros',
                'level' => 135,
                'location' => 'Latarniane Wybrzeże, Dolina Pustynnych Kręgów',
                'region' => 'Tuzmer',
                'profession' => 'Tropiciel',
                'element' => 'Fizyczny + Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/szkielet_pirata.gif',

            ],
            [
                'name' => 'Baca bez Łowiec',
                'rank' => 'heros',
                'level' => 144,
                'location' => 'Wyjący Wąwóz, Babi Wzgórek',
                'region' => 'Werbin',
                'profession' => 'Łowca',
                'element' => 'Trucizna',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/baca-bez-lowiec.gif',

            ],
            [
                'name' => 'Czarująca Atalia',
                'rank' => 'heros',
                'level' => 157,
                'location' => 'Tristam',
                'region' => 'Werbin',
                'profession' => 'Mag',
                'element' => 'Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/czarujaca-atalia.gif',

            ],
            [
                'name' => 'Obłąkany Łowca Orków',
                'rank' => 'heros',
                'level' => 165,
                'location' => 'Osada Czerwonych Orków',
                'region' => 'Werbin',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/oblakany_ac1dae9d.gif',

            ],
            [
                'name' => 'Lichwiarz Grauhaz',
                'rank' => 'heros',
                'level' => 177,
                'location' => 'Kryształowa Grota',
                'region' => 'Ithan',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/lichwiarz_grauhaz.gif',

            ],
            [
                'name' => 'Viviana Nandin',
                'rank' => 'heros',
                'level' => 185,
                'location' => 'Ruiny Tass Zhil',
                'region' => 'Thuzal',
                'profession' => 'Tropiciel',
                'element' => 'Fizyczny + Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/viv_nandin_i3bd1.gif',

            ],
            [
                'name' => 'Przeraza',
                'rank' => 'heros',
                'level' => 194,
                'location' => 'Złudny Trakt',
                'region' => 'Thuzal',
                'profession' => 'Mag',
                'element' => 'Zimno',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/przeraza.gif',

            ],
            [
                'name' => 'Demonis Pan Nicości',
                'rank' => 'heros',
                'level' => 205,
                'location' => 'Przedsionek Kultu',
                'region' => 'Nithal',
                'profession' => 'Mag',
                'element' => 'Ogień',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/sekta_demon_cz_s.gif',

            ],
            [
                'name' => 'Mulher Ma',
                'rank' => 'heros',
                'level' => 214,
                'location' => 'Szczerba Samobójców',
                'region' => 'Thuzal',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/mulher_ma.gif',

            ],
            [
                'name' => 'Vapor Veneno',
                'rank' => 'heros',
                'level' => 231,
                'location' => 'Kryształowa Grota',
                'region' => 'Tuzmer',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/joziniec_bagienny.gif',

            ],
            [
                'name' => 'Dęborożec',
                'rank' => 'heros',
                'level' => 244,
                'location' => 'Wąwóz Zakorzenionych Dusz',
                'region' => 'Mythar',
                'profession' => 'Wojownik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/zwierz_kniei.gif',

            ],
            [
                'name' => 'Tepeyollotl',
                'rank' => 'heros',
                'level' => 258,
                'location' => 'Altepetl Mahoptekan',
                'region' => 'Mythar',
                'profession' => 'Tancerz Ostrzy',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/tep_35ecb966.gif',

            ],
            [
                'name' => 'Widmo Triady',
                'rank' => 'heros',
                'level' => 265,
                'location' => 'Potępione Zamczysko',
                'region' => 'Mythar',
                'profession' => 'Mag',
                'element' => 'Błyskawice',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/trist2_widmo_triady.gif',

            ],
            [
                'name' => 'Negthotep Czarny Kapłan',
                'rank' => 'heros',
                'level' => 271,
                'location' => 'Ruiny Pustynnych Burz',
                'region' => 'Tuzmer',
                'profession' => 'Łowca',
                'element' => 'Trucizna',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/negthotep.gif',

            ],
            [
                'name' => 'Młody Smok',
                'rank' => 'heros',
                'level' => 282,
                'location' => 'Pustynia Shaiharrud',
                'region' => 'Tuzmer',
                'profession' => 'Mag',
                'element' => 'Ogień',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/her/smokbarb.gif',

            ],



            // ================= ELITA II =================
            [
                'name' => 'Mushita',
                'rank' => 'elita2',
                'level' => 23,
                'location' => 'Grota Dzikiego Kota',
                'region' => 'Torneg',
                'profession' => 'Wojnik',
                'element' => 'Fizyczny',
                'has_minions' => false,
                'image_url' => 'https://micc.garmory-cdn.cloud/obrazki/npc/e2/st-puma.gif',
            ],

        ]);
    }
}
