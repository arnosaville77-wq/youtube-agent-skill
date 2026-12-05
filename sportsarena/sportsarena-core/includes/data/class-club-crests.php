<?php
/**
 * Original club crests, built by the site itself and shipped as static SVG
 * files (assets/crests/{slug}.svg), so every club has a crest that always
 * loads: no external host, no licence needed, no broken image.
 *
 * Each crest is an original design (shield, kit colours, kit pattern and a
 * simple symbol). It is not a copy of the club's trademarked badge. Kit
 * colours come from the catalogue below; clubs that are not listed get
 * stable colours derived from their name. Crests carry no text, so they fit
 * every language of the site.
 *
 * Order on the site: logo uploaded by the editor, then the data provider's
 * licensed crest (when enabled), then this crest.
 *
 * @package SportsArena\Core
 */

namespace SportsArena\Core\Data;

defined( 'ABSPATH' ) || exit;

/**
 * Crest generator and catalogue.
 */
final class Club_Crests {

	/**
	 * Folder of the pre-built crests, relative to the plugin.
	 */
	const DIR = 'assets/crests/';

	/**
	 * Kit colours: English name => "primary,secondary,pattern[,symbol colour]".
	 * Patterns: plain, stripes, pinstripes, hoops, halves, quarters, sash,
	 * diagonal, band, vband, cross, chevron.
	 *
	 * @return array<string,string>
	 */
	public static function catalogue() {
		return array(
			// England.
			'Arsenal'                  => '#EF0107,#FFFFFF,plain,#063672',
			'Aston Villa'              => '#670E36,#95BFE5,halves',
			'Bournemouth'              => '#DA291C,#000000,stripes',
			'Brentford'                => '#E30613,#FFFFFF,stripes',
			'Brighton'                 => '#0057B8,#FFFFFF,stripes',
			'Burnley'                  => '#6C1D45,#99D6EA,halves',
			'Chelsea'                  => '#034694,#FFFFFF,plain',
			'Crystal Palace'           => '#1B458F,#C4122E,stripes',
			'Everton'                  => '#003399,#FFFFFF,plain',
			'Fulham'                   => '#FFFFFF,#000000,band',
			'Leeds United'             => '#FFFFFF,#1D428A,band,#FFCD00',
			'Leicester'                => '#003090,#FDBE11,plain',
			'Liverpool'                => '#C8102E,#F6EB61,plain',
			'Manchester City'          => '#6CABDD,#1C2C5B,plain',
			'Manchester United'        => '#DA291C,#000000,plain,#FBE122',
			'Newcastle'                => '#241F20,#FFFFFF,stripes',
			'Nottingham Forest'        => '#DD0000,#FFFFFF,chevron',
			'Southampton'              => '#D71920,#FFFFFF,stripes',
			'Sunderland'               => '#EB172B,#FFFFFF,pinstripes',
			'Tottenham'                => '#FFFFFF,#132257,plain',
			'West Ham'                 => '#7A263A,#1BB1E7,halves',
			'Wolves'                   => '#FDB913,#231F20,plain',
			'Coventry City'            => '#59CBE8,#FFFFFF,pinstripes,#0C2340',
			'Ipswich Town'             => '#0033A0,#FFFFFF,plain',
			'Hull City'                => '#F5A12D,#000000,stripes',
			'Norwich'                  => '#FFF200,#00A650,plain',
			'Watford'                  => '#FBEE23,#000000,plain,#ED2127',
			'West Brom'                => '#122F67,#FFFFFF,stripes',
			'Middlesbrough'            => '#E21A23,#FFFFFF,band',
			'Blackburn'                => '#009EE0,#FFFFFF,halves',
			'Bristol City'             => '#E21A23,#FFFFFF,quarters',
			'Cardiff'                  => '#0070B5,#FFFFFF,chevron',
			'Charlton'                 => '#D4021D,#FFFFFF,vband',
			'Derby'                    => '#FFFFFF,#000000,chevron',
			'Luton'                    => '#F78F1E,#002D62,plain',
			'Millwall'                 => '#001D5E,#FFFFFF,band',
			'Oxford United'            => '#FFF200,#002147,band',
			'Plymouth'                 => '#00513F,#FFFFFF,plain',
			'Portsmouth'               => '#001489,#FFFFFF,chevron',
			'Preston'                  => '#FFFFFF,#001A47,vband',
			'QPR'                      => '#1D5BA4,#FFFFFF,hoops',
			'Sheffield Utd'            => '#EE2737,#FFFFFF,stripes,#000000',
			'Sheffield Wednesday'      => '#003399,#FFFFFF,stripes',
			'Stoke City'               => '#E03A3E,#FFFFFF,pinstripes',
			'Swansea'                  => '#FFFFFF,#000000,plain',
			'Wrexham'                  => '#D71920,#FFFFFF,band',
			// Spain.
			'Real Madrid'              => '#FFFFFF,#FEBE10,plain,#00529F',
			'Barcelona'                => '#A50044,#004D98,stripes,#EDBB00',
			'Atletico Madrid'          => '#CB3524,#FFFFFF,stripes,#272E61',
			'Sevilla'                  => '#FFFFFF,#D71920,band',
			'Real Sociedad'            => '#0067B1,#FFFFFF,stripes',
			'Villarreal'               => '#FFE667,#005187,plain',
			'Real Betis'               => '#00954C,#FFFFFF,stripes',
			'Valencia'                 => '#FFFFFF,#000000,plain,#EE3524',
			'Athletic Club'            => '#EE2523,#FFFFFF,stripes,#000000',
			'Celta Vigo'               => '#8AC3EE,#FFFFFF,plain,#E5254E',
			'Osasuna'                  => '#D91A21,#0A346F,plain',
			'Getafe'                   => '#005999,#FFFFFF,plain',
			'Rayo Vallecano'           => '#FFFFFF,#E53027,sash',
			'Espanyol'                 => '#007FC8,#FFFFFF,stripes',
			'Alaves'                   => '#0761AF,#FFFFFF,pinstripes',
			'Elche'                    => '#FFFFFF,#05642C,band',
			'Levante'                  => '#B4053F,#004D98,halves',
			'Malaga'                   => '#0080C8,#FFFFFF,vband',
			'Racing Santander'         => '#FFFFFF,#00843D,plain',
			'Deportivo La Coruna'      => '#0067B1,#FFFFFF,hoops',
			'Girona'                   => '#DA291C,#FFFFFF,stripes',
			'Mallorca'                 => '#E20613,#000000,plain',
			'Las Palmas'               => '#FFE400,#0057A6,plain',
			'Almeria'                  => '#EE1119,#FFFFFF,pinstripes',
			'Cadiz'                    => '#FFE600,#0045A7,chevron',
			'Granada CF'               => '#C31632,#FFFFFF,hoops',
			'Leganes'                  => '#0059A8,#FFFFFF,stripes',
			'Valladolid'               => '#921B88,#FFFFFF,stripes',
			'Real Oviedo'              => '#0047AB,#FFFFFF,plain',
			'Real Zaragoza'            => '#FFFFFF,#0054A6,band',
			'Sporting Gijon'           => '#E30613,#FFFFFF,pinstripes,#0047AB',
			'Eibar'                    => '#A50044,#004D98,quarters',
			// Italy.
			'Inter'                    => '#0068A8,#000000,stripes,#FFFFFF',
			'AC Milan'                 => '#FB090B,#000000,stripes,#FFFFFF',
			'Juventus'                 => '#FFFFFF,#000000,stripes',
			'Napoli'                   => '#12A0D7,#FFFFFF,plain',
			'Atalanta'                 => '#1E71B8,#000000,stripes,#FFFFFF',
			'AS Roma'                  => '#8E1F2F,#F0BC42,plain',
			'Lazio'                    => '#87D8F7,#15366B,plain',
			'Fiorentina'               => '#482E92,#FFFFFF,plain',
			'Bologna'                  => '#A21C26,#1A2F48,stripes,#FFFFFF',
			'Torino'                   => '#8A1E03,#FFFFFF,plain',
			'Genoa'                    => '#A41D21,#001D4F,halves,#FFFFFF',
			'Cagliari'                 => '#A01F2F,#002350,halves,#FFFFFF',
			'Como'                     => '#003DA5,#FFFFFF,plain',
			'Lecce'                    => '#FFED00,#DA291C,stripes',
			'Udinese'                  => '#FFFFFF,#000000,pinstripes',
			'Parma'                    => '#FFFFFF,#000000,cross,#FFD200',
			'Sassuolo'                 => '#00A752,#000000,stripes,#FFFFFF',
			'Monza'                    => '#E2001A,#FFFFFF,band',
			'Frosinone'                => '#FFE600,#0054A6,halves',
			'Venezia'                  => '#000000,#F28C00,chevron,#009245',
			'Empoli'                   => '#005BAA,#FFFFFF,band',
			'Hellas Verona'            => '#002F6C,#FFE000,band',
			'Cremonese'                => '#AD1E2D,#9EA2A2,stripes,#FFFFFF',
			'Pisa'                     => '#000000,#004B9B,stripes,#FFFFFF',
			'Palermo'                  => '#F7A1C4,#000000,plain',
			'Salernitana'              => '#7B1B24,#FFFFFF,plain',
			'Sampdoria'                => '#1B5497,#FFFFFF,band,#E30613',
			'Spezia'                   => '#FFFFFF,#000000,vband',
			// Germany.
			'Bayern Munich'            => '#DC052D,#FFFFFF,plain,#0066B2',
			'Borussia Dortmund'        => '#FDE100,#000000,plain',
			'Bayer Leverkusen'         => '#E32221,#000000,halves,#FFFFFF',
			'RB Leipzig'               => '#FFFFFF,#DD0741,plain,#001F47',
			'Eintracht Frankfurt'      => '#000000,#E1000F,plain,#FFFFFF',
			'VfB Stuttgart'            => '#FFFFFF,#E32219,band',
			'Freiburg'                 => '#E2001A,#000000,plain,#FFFFFF',
			'Werder Bremen'            => '#1D9053,#FFFFFF,plain',
			'Borussia Monchengladbach' => '#FFFFFF,#000000,band,#00A859',
			'Hoffenheim'               => '#1961B5,#FFFFFF,plain',
			'Mainz 05'                 => '#C3141E,#FFFFFF,plain',
			'Augsburg'                 => '#BA3733,#FFFFFF,band,#46714D',
			'Union Berlin'             => '#EB1923,#FFED00,plain',
			'FC Koln'                  => '#FFFFFF,#ED1C24,band',
			'Hamburger SV'             => '#0A3F86,#FFFFFF,plain,#000000',
			'Heidenheim'               => '#E30613,#003B79,halves,#FFFFFF',
			'St. Pauli'                => '#624839,#FFFFFF,plain',
			'Wolfsburg'                => '#65B32E,#FFFFFF,plain',
			'Bochum'                   => '#005CA9,#FFFFFF,plain',
			'Schalke 04'               => '#004D9D,#FFFFFF,plain',
			'Paderborn'                => '#005CA9,#000000,stripes,#FFFFFF',
			'Elversberg'               => '#FFFFFF,#000000,halves',
			'Darmstadt'                => '#004E9E,#FFFFFF,pinstripes',
			'Hertha Berlin'            => '#005CA9,#FFFFFF,stripes',
			'Holstein Kiel'            => '#003C8F,#E30613,plain,#FFFFFF',
			'Karlsruher SC'            => '#0033A0,#FFFFFF,chevron',
			'Hannover 96'              => '#E2001A,#000000,plain,#FFFFFF',
			'Fortuna Düsseldorf'       => '#DA251D,#FFFFFF,vband',
			// France.
			'Paris Saint Germain'      => '#004170,#DA291C,vband,#FFFFFF',
			'Marseille'                => '#FFFFFF,#2FAEE0,plain',
			'Lyon'                     => '#FFFFFF,#14387F,chevron,#DA001A',
			'Monaco'                   => '#E7171F,#FFFFFF,diagonal',
			'Lille'                    => '#E01E13,#20325F,plain,#FFFFFF',
			'Lens'                     => '#FFD800,#E30613,halves',
			'Nice'                     => '#000000,#E30613,stripes,#FFFFFF',
			'Rennes'                   => '#E13327,#000000,band,#FFFFFF',
			'Strasbourg'               => '#009FE3,#FFFFFF,plain',
			'Brest'                    => '#E30613,#FFFFFF,plain',
			'Toulouse'                 => '#3D195B,#FFFFFF,plain',
			'Nantes'                   => '#FCD405,#00873C,plain',
			'Auxerre'                  => '#FFFFFF,#0067B1,plain',
			'Angers'                   => '#000000,#FFFFFF,stripes',
			'Le Havre'                 => '#87CEEB,#003B71,halves',
			'Lorient'                  => '#F58113,#000000,plain,#FFFFFF',
			'Paris FC'                 => '#0B1F44,#A5C9E1,plain',
			'Le Mans'                  => '#E30613,#FFED00,halves',
			'Troyes'                   => '#0072CE,#FFFFFF,plain',
			'Metz'                     => '#8B1538,#FFFFFF,plain',
			'Montpellier'              => '#003E7E,#F37021,plain',
			'Reims'                    => '#E30613,#FFFFFF,chevron',
			'Saint Etienne'            => '#009639,#FFFFFF,plain',
			'Bordeaux'                 => '#0D2D5B,#FFFFFF,chevron',
			'Clermont Foot'            => '#C8102E,#00205B,halves,#FFFFFF',
			// Netherlands.
			'Ajax'                     => '#FFFFFF,#D2122E,vband',
			'PSV Eindhoven'            => '#ED1C24,#FFFFFF,stripes',
			'Feyenoord'                => '#FFFFFF,#E30613,halves',
			'AZ Alkmaar'               => '#E30613,#FFFFFF,plain',
			'FC Twente'                => '#E30613,#FFFFFF,band',
			'FC Utrecht'               => '#E30613,#FFFFFF,quarters',
			'Heerenveen'               => '#0052A5,#FFFFFF,stripes',
			'Groningen'                => '#00A650,#FFFFFF,plain',
			'Sparta Rotterdam'         => '#E30613,#FFFFFF,pinstripes',
			'NEC Nijmegen'             => '#E30613,#00843D,stripes,#FFFFFF',
			'Go Ahead Eagles'          => '#E30613,#FFD700,band',
			'Heracles'                 => '#000000,#FFFFFF,pinstripes',
			'Fortuna Sittard'          => '#FFD700,#00843D,plain',
			'PEC Zwolle'               => '#0057B8,#FFFFFF,plain',
			'NAC Breda'                => '#FFD700,#000000,plain',
			'Willem II'                => '#FFFFFF,#E30613,stripes,#0047AB',
			'Excelsior'                => '#000000,#E30613,stripes,#FFFFFF',
			'Telstar'                  => '#FFFFFF,#E30613,plain',
			// Portugal.
			'Benfica'                  => '#E83030,#FFFFFF,plain',
			'FC Porto'                 => '#0060B1,#FFFFFF,stripes',
			'Sporting CP'              => '#008057,#FFFFFF,hoops',
			'SC Braga'                 => '#E30613,#FFFFFF,band',
			'Guimaraes'                => '#FFFFFF,#000000,band',
			'Rio Ave'                  => '#00843D,#FFFFFF,stripes',
			'Gil Vicente'              => '#E30613,#0055A4,plain,#FFFFFF',
			'Famalicao'                => '#0055A4,#FFFFFF,halves',
			'Estoril'                  => '#FFED00,#0055A4,stripes',
			'Arouca'                   => '#FFD700,#0055A4,plain',
			'Moreirense'               => '#00843D,#FFFFFF,plain',
			'Casa Pia'                 => '#000000,#FFFFFF,plain',
			'Nacional'                 => '#000000,#FFFFFF,stripes',
			'Santa Clara'              => '#E30613,#FFFFFF,plain',
			'Tondela'                  => '#FFED00,#00843D,stripes',
			'Estrela'                  => '#E30613,#FFFFFF,stripes',
			'Alverca'                  => '#E30613,#FFFFFF,halves',
			// Turkey.
			'Galatasaray'              => '#A90432,#FDB912,halves',
			'Fenerbahce'               => '#FFED00,#002F6C,stripes',
			'Besiktas'                 => '#000000,#FFFFFF,stripes',
			'Trabzonspor'              => '#840B30,#1D9CD8,stripes',
			'Basaksehir'               => '#F26522,#002F6C,plain',
			'Samsunspor'               => '#E30613,#FFFFFF,plain',
			'Goztepe'                  => '#FFD700,#E30613,stripes',
			'Kasimpasa'                => '#003D7C,#FFFFFF,plain',
			'Konyaspor'                => '#00843D,#FFFFFF,band',
			'Kayserispor'              => '#FFD700,#E30613,halves',
			'Rizespor'                 => '#00843D,#0055A4,stripes,#FFFFFF',
			'Antalyaspor'              => '#E30613,#FFFFFF,stripes',
			'Alanyaspor'               => '#F58113,#00843D,plain',
			'Gaziantep FK'             => '#E30613,#000000,stripes,#FFFFFF',
			'Kocaelispor'              => '#00843D,#000000,stripes,#FFFFFF',
			'Genclerbirligi'           => '#E30613,#000000,halves,#FFFFFF',
			'Eyupspor'                 => '#8E3A97,#FFD700,plain',
			'Fatih Karagumruk'         => '#E30613,#000000,plain,#FFFFFF',
			// Belgium.
			'Club Brugge'              => '#0062B1,#000000,stripes,#FFFFFF',
			'Anderlecht'               => '#4B2E83,#FFFFFF,plain',
			'Genk'                     => '#0055A4,#FFFFFF,plain',
			'Gent'                     => '#0055A4,#FFFFFF,halves',
			'Antwerp'                  => '#E30613,#FFFFFF,plain',
			'Standard Liege'           => '#E30613,#FFFFFF,band',
			'Union St. Gilloise'       => '#FFD700,#0055A4,plain',
			'Cercle Brugge'            => '#00843D,#000000,stripes,#FFFFFF',
			'Charleroi'                => '#000000,#FFFFFF,pinstripes',
			'Mechelen'                 => '#FFD700,#E30613,stripes',
			'OH Leuven'                => '#FFFFFF,#00843D,plain,#E30613',
			'Westerlo'                 => '#0055A4,#FFD700,plain',
			'Sint-Truiden'             => '#FFD700,#0055A4,band',
			'Zulte Waregem'            => '#E30613,#00843D,halves,#FFFFFF',
			// Scotland.
			'Celtic'                   => '#018749,#FFFFFF,hoops',
			'Rangers'                  => '#1B458F,#FFFFFF,plain,#E30613',
			'Aberdeen'                 => '#E30613,#FFFFFF,plain',
			'Hearts'                   => '#8A1538,#FFFFFF,plain',
			'Hibernian'                => '#00843D,#FFFFFF,plain',
			'Dundee'                   => '#002F6C,#FFFFFF,plain',
			'Dundee United'            => '#F58113,#000000,plain',
			'Kilmarnock'               => '#0055A4,#FFFFFF,stripes',
			'Motherwell'               => '#FDB913,#8A1538,band',
			'St Mirren'                => '#000000,#FFFFFF,stripes',
			'Livingston'               => '#FFD700,#000000,plain',
			'Falkirk'                  => '#002F6C,#FFFFFF,chevron',
			// Saudi Arabia.
			'Al-Hilal Saudi FC'        => '#0047AB,#FFFFFF,plain',
			'Al-Nassr'                 => '#FFD700,#0047AB,plain',
			'Al-Ittihad FC'            => '#000000,#FFD700,stripes',
			'Al-Ahli Jeddah'           => '#00843D,#FFFFFF,plain',
			'Al-Shabab'                => '#FFFFFF,#000000,halves',
			'Al-Taawoun'               => '#FFD700,#002F6C,band',
			'Al-Qadsiah'               => '#E30613,#FFD700,plain',
			'Al-Ettifaq'               => '#00843D,#E30613,halves,#FFFFFF',
			'Al-Fateh'                 => '#0047AB,#FFFFFF,chevron',
			'Al-Khaleej'               => '#FFD700,#00843D,plain',
			'Al-Fayha'                 => '#F58113,#0047AB,plain',
			'Al-Riyadh'                => '#E30613,#000000,plain,#FFFFFF',
			'Al-Kholood'               => '#FFD700,#000000,band',
			'Al-Hazem'                 => '#E30613,#FFFFFF,stripes',
			'Neom'                     => '#1A1A1A,#2EC4B6,plain',
			'Diriyah'                  => '#7A5230,#F2E3C6,plain',
			'Abha'                     => '#00843D,#FFFFFF,band',
			'Al-Faisaly'               => '#8B1538,#FFD700,plain',
			// Egypt.
			'Al Ahly'                  => '#C8102E,#FFFFFF,plain',
			'Zamalek SC'               => '#FFFFFF,#E30613,band',
			'Pyramids FC'              => '#002F6C,#87CEEB,plain',
			'Al Masry'                 => '#00843D,#FFFFFF,plain',
			'Ceramica Cleopatra'       => '#F58113,#002F6C,plain',
			'ZED FC'                   => '#000000,#FFD700,plain',
			'Smouha'                   => '#0055A4,#FFFFFF,plain',
			'ENPPI'                    => '#E30613,#FFFFFF,chevron',
			'National Bank of Egypt'   => '#0047AB,#FFD700,plain',
			'Al Ittihad Alexandria'    => '#00843D,#FFFFFF,stripes',
			'Al Mokawloon Al Arab'     => '#FFD700,#000000,plain',
			'Modern Sport'             => '#6A0DAD,#FFFFFF,plain',
			'El Gouna'                 => '#0096C7,#F58113,plain',
			'Petrojet'                 => '#FFD700,#0047AB,band',
			'Talaea El Gaish'          => '#E30613,#000000,halves,#FFFFFF',
			'Ghazl El Mahalla'         => '#FFFFFF,#0055A4,band',
			'Wadi Degla'               => '#E30613,#000000,sash,#FFFFFF',
			'El Qanah'                 => '#0055A4,#FFFFFF,stripes',
			'Abu Qir Semad'            => '#00843D,#FFD700,plain',
			'Asyut Petroleum'          => '#E30613,#FFD700,plain',
			// Morocco and Tunisia.
			'Wydad AC'                 => '#E30613,#FFFFFF,plain',
			'Raja Casablanca'          => '#00843D,#FFFFFF,plain',
			'AS FAR'                   => '#000000,#E30613,halves,#FFFFFF',
			'RS Berkane'               => '#F58113,#000000,plain',
			'FUS Rabat'                => '#E30613,#FFD700,stripes',
			'Maghreb Fez'              => '#FFD700,#000000,stripes',
			'Hassania Agadir'          => '#E30613,#FFFFFF,band',
			'IR Tanger'                => '#0055A4,#FFFFFF,stripes',
			'Union Touarga'            => '#0047AB,#FFD700,plain',
			'COD Meknes'               => '#E30613,#00843D,halves,#FFFFFF',
			'Difaa El Jadida'          => '#00843D,#FFFFFF,band',
			'RCA Zemamra'              => '#E30613,#FFFFFF,sash',
			'Kawkab Marrakech'         => '#E30613,#FFFFFF,stripes',
			'Moghreb Tetouan'          => '#FFFFFF,#E30613,stripes',
			'Amal Tiznit'              => '#00843D,#E30613,plain,#FFFFFF',
			'Widad Temara'             => '#0055A4,#FFFFFF,chevron',
			'Esperance de Tunis'       => '#E30613,#FFD700,stripes',
			// Basketball.
			'Los Angeles Lakers'       => '#552583,#FDB927,plain',
			'Boston Celtics'           => '#007A33,#FFFFFF,plain',
			'Golden State Warriors'    => '#1D428A,#FFC72C,plain',
			'Denver Nuggets'           => '#0E2240,#FEC524,plain',
		);
	}

	/**
	 * Other spellings sent by providers => catalogue name.
	 *
	 * @return array<string,string>
	 */
	private static function aliases() {
		return array(
			'Bayern München'           => 'Bayern Munich',
			'Borussia Mönchengladbach' => 'Borussia Monchengladbach',
			'FC Augsburg'              => 'Augsburg',
			'FSV Mainz 05'             => 'Mainz 05',
			'SC Freiburg'              => 'Freiburg',
			'FC St. Pauli'             => 'St. Pauli',
			'VfL Wolfsburg'            => 'Wolfsburg',
			'VfL Bochum'               => 'Bochum',
			'1. FC Köln'               => 'FC Koln',
			'1. FC Heidenheim'         => 'Heidenheim',
			'Club Brugge KV'           => 'Club Brugge',
			'Stade Brestois 29'        => 'Brest',
			'Verona'                   => 'Hellas Verona',
			'Paris Saint-Germain'      => 'Paris Saint Germain',
			'Manchester Utd'           => 'Manchester United',
			'Tottenham Hotspur'        => 'Tottenham',
			'Newcastle United'         => 'Newcastle',
			'Wolverhampton Wanderers'  => 'Wolves',
			'West Ham United'          => 'West Ham',
			'Leicester City'           => 'Leicester',
			'Al-Hilal'                 => 'Al-Hilal Saudi FC',
			'Al Hilal'                 => 'Al-Hilal Saudi FC',
			'Al Nassr'                 => 'Al-Nassr',
			'Al-Ittihad'               => 'Al-Ittihad FC',
			'Al Ittihad'               => 'Al-Ittihad FC',
			'Al Ahli'                  => 'Al-Ahli Jeddah',
			'Al-Ahli'                  => 'Al-Ahli Jeddah',
			'Zamalek'                  => 'Zamalek SC',
			'Pyramids'                 => 'Pyramids FC',
			'Wydad'                    => 'Wydad AC',
			'Raja'                     => 'Raja Casablanca',
		);
	}

	/**
	 * Palette for clubs that are not in the catalogue.
	 *
	 * @return array<int,string>
	 */
	private static function palette() {
		return array( '#C8102E', '#0047AB', '#00843D', '#F58113', '#6A0DAD', '#002F6C', '#8B1538', '#0096C7', '#1A1A1A', '#B8860B', '#2E7D32', '#AD1457' );
	}

	/**
	 * Catalogue name of a club: provider spellings ("Manchester Utd",
	 * "Bayern München") are mapped to the catalogue entry.
	 *
	 * @param string $name English club name.
	 * @return string
	 */
	public static function canonical( $name ) {
		$name    = trim( (string) $name );
		$aliases = self::aliases();
		return $aliases[ $name ] ?? $name;
	}

	/**
	 * File name of a club's crest.
	 *
	 * @param string $name English club name.
	 * @return string
	 */
	public static function slug( $name ) {
		return sanitize_title( remove_accents( (string) $name ) );
	}

	/**
	 * Crest design of a club: colours, pattern, shield shape and symbol.
	 *
	 * @param string $name  English club name.
	 * @param string $sport Sport slug.
	 * @return array{c1:string,c2:string,c3:string,pattern:string,shape:int,symbol:int,round:bool}
	 */
	public static function design( $name, $sport = 'football' ) {
		$name    = trim( (string) $name );
		$aliases = self::aliases();
		$key     = $aliases[ $name ] ?? $name;
		$list    = self::catalogue();
		$hash    = (int) sprintf( '%u', crc32( self::slug( $key ) ) );
		if ( isset( $list[ $key ] ) ) {
			$parts = explode( ',', $list[ $key ] );
		} else {
			$colors  = self::palette();
			$c1      = $colors[ $hash % count( $colors ) ];
			$c2      = array( '#FFFFFF', '#FFD700', '#000000' )[ ( $hash >> 4 ) % 3 ];
			$pattern = array( 'plain', 'stripes', 'halves', 'band', 'sash', 'hoops', 'chevron', 'vband' )[ ( $hash >> 6 ) % 8 ];
			$parts   = array( $c1, $c2, $pattern );
		}
		return array(
			'c1'      => $parts[0],
			'c2'      => $parts[1],
			'c3'      => $parts[3] ?? $parts[0],
			'pattern' => $parts[2],
			'shape'   => $hash % 3,
			'symbol'  => ( $hash >> 3 ) % 5,
			'round'   => 'football' !== $sport,
		);
	}

	/**
	 * Standalone SVG of a club's crest.
	 *
	 * @param string $name  English club name.
	 * @param string $sport Sport slug.
	 * @return string
	 */
	public static function svg( $name, $sport = 'football' ) {
		$d       = self::design( $name, $sport );
		$shapes  = array(
			'M32 3 57 10v20c0 16-11 26-25 31C18 56 7 46 7 30V10z',
			'M8 6h48v26c0 16-11 26-24 29C19 58 8 48 8 32z',
			'M8 8q12-4 24 0 12-4 24 0v22c0 16-10 26-24 31C18 56 8 46 8 30z',
		);
		$outline = $d['round'] ? 'M32 4a28 28 0 1 0 0 56 28 28 0 1 0 0-56z' : $shapes[ $d['shape'] ];
		$c1      = $d['c1'];
		$c2      = $d['c2'];
		$pattern = self::pattern( $d['pattern'], $c2 );
		$symbol  = $d['round'] ? self::ball_basket( $d['c3'] ) : self::symbol( $d['symbol'], $d['c3'] );
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
			. '<defs><clipPath id="c"><path d="' . $outline . '"/></clipPath></defs>'
			. '<path d="' . $outline . '" fill="' . $c1 . '"/>'
			. '<g clip-path="url(#c)">' . $pattern . '<path d="M0 0h32v64H0z" fill="#fff" fill-opacity=".08"/></g>'
			. '<path d="' . $outline . '" fill="none" stroke="' . $c2 . '" stroke-width="3"/>'
			. '<path d="' . $outline . '" fill="none" stroke="#0b1b2b" stroke-opacity=".35" stroke-width="1"/>'
			. '<circle cx="32" cy="32" r="12" fill="' . $c2 . '" stroke="' . $c1 . '" stroke-width="2"/>'
			. $symbol
			. '</svg>';
	}

	/**
	 * Kit pattern in the secondary colour.
	 *
	 * @param string $pattern Pattern name.
	 * @param string $color   Colour.
	 * @return string
	 */
	private static function pattern( $pattern, $color ) {
		$fill = ' fill="' . $color . '"';
		switch ( $pattern ) {
			case 'stripes':
				return '<path d="M10 0h7v64h-7zM24 0h7v64h-7zM38 0h7v64h-7zM52 0h7v64h-7z"' . $fill . '/>';
			case 'pinstripes':
				return '<path d="M12 0h3v64h-3zM22 0h3v64h-3zM32 0h3v64h-3zM42 0h3v64h-3zM52 0h3v64h-3z"' . $fill . '/>';
			case 'hoops':
				return '<path d="M0 12h64v7H0zM0 26h64v7H0zM0 40h64v7H0zM0 54h64v7H0z"' . $fill . '/>';
			case 'halves':
				return '<path d="M32 0h32v64H32z"' . $fill . '/>';
			case 'quarters':
				return '<path d="M32 0h32v32H32zM0 32h32v32H0z"' . $fill . '/>';
			case 'sash':
				return '<path d="M0 6 8 0l56 56-8 8z"' . $fill . '/>';
			case 'diagonal':
				return '<path d="M64 0v64H0z"' . $fill . '/>';
			case 'band':
				return '<path d="M0 24h64v16H0z"' . $fill . '/>';
			case 'vband':
				return '<path d="M24 0h16v64H24z"' . $fill . '/>';
			case 'cross':
				return '<path d="M26 0h12v64H26zM0 26h64v12H0z"' . $fill . '/>';
			case 'chevron':
				return '<path d="M2 10 32 32 62 10" fill="none" stroke="' . $color . '" stroke-width="8"/>';
			default:
				return '';
		}
	}

	/**
	 * Centre symbol: star, ball, crown, tower or bolt.
	 *
	 * @param int    $index Symbol index.
	 * @param string $color Colour.
	 * @return string
	 */
	private static function symbol( $index, $color ) {
		$fill    = ' fill="' . $color . '"';
		$symbols = array(
			'<path d="m32 23.5 2.5 5.6 6 .6-4.5 4 1.3 6-5.3-3.1-5.3 3.1 1.3-6-4.5-4 6-.6z"' . $fill . '/>',
			'<circle cx="32" cy="32" r="7.5"' . $fill . '/><path d="m32 28.2 3.6 2.6-1.4 4.2h-4.4l-1.4-4.2z" fill="#fff"/>',
			'<path d="M24 38h16l1.5-11-5.5 4.5-4-7-4 7-5.5-4.5z"' . $fill . '/>',
			'<path d="M25 39V28h3v-3h2.5v3h3v-3H36v3h3v11h-5v-5h-4v5z"' . $fill . '/>',
			'<path d="M34 22 25 34h6l-2 9 10-13h-6z"' . $fill . '/>',
		);
		return $symbols[ $index % count( $symbols ) ];
	}

	/**
	 * Basketball symbol for basketball clubs.
	 *
	 * @param string $color Colour.
	 * @return string
	 */
	private static function ball_basket( $color ) {
		return '<circle cx="32" cy="32" r="8" fill="none" stroke="' . $color . '" stroke-width="1.8"/>'
			. '<path d="M24 32h16M32 24v16M26.5 26.5c3 3 3 8 0 11M37.5 26.5c-3 3-3 8 0 11" fill="none" stroke="' . $color . '" stroke-width="1.5"/>';
	}

	/**
	 * URL of a club's crest: the pre-built file, or the same SVG inline.
	 *
	 * @param string $name  English club name.
	 * @param string $sport Sport slug.
	 * @return string
	 */
	public static function url( $name, $sport = 'football' ) {
		$file = self::DIR . self::slug( $name ) . '.svg';
		if ( is_readable( SPORTSARENA_CORE_DIR . $file ) ) {
			return SPORTSARENA_CORE_URL . $file;
		}
		return 'data:image/svg+xml,' . rawurlencode( self::svg( $name, $sport ) );
	}

	/**
	 * Crest URL of a team post.
	 *
	 * @param int $team_id Team ID.
	 * @return string
	 */
	public static function for_team( $team_id ) {
		$terms = get_the_terms( $team_id, 'sport' );
		$sport = $terms && ! is_wp_error( $terms ) ? $terms[0]->slug : 'football';
		$name  = (string) get_post_meta( $team_id, '_sa_name_en', true );
		return self::url( '' !== $name ? $name : get_the_title( $team_id ), $sport );
	}

	/**
	 * Write every catalogue crest to assets/crests/ (WP-CLI: wp sportsarena crests).
	 *
	 * @return int Number of files written.
	 */
	public static function build() {
		$dir = SPORTSARENA_CORE_DIR . self::DIR;
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
		}
		$count      = 0;
		$basketball = array( 'Los Angeles Lakers', 'Boston Celtics', 'Golden State Warriors', 'Denver Nuggets' );
		foreach ( array_keys( self::catalogue() ) as $name ) {
			$sport = in_array( $name, $basketball, true ) ? 'basketball' : 'football';
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Build step run from WP-CLI.
			if ( false !== file_put_contents( $dir . self::slug( $name ) . '.svg', self::svg( $name, $sport ) . "\n" ) ) {
				++$count;
			}
		}
		return $count;
	}
}
