<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        // Svuota la tabella prima di inserire
        // NUOVO (funziona)
        DB::table('products')->delete();

        $products = [
            // ========== IMBRACATURE ==========
            [
                'name' => 'Black Diamond Momentum',
                'description' => 'Imbracatura versatile e confortevole, perfetta per principianti. Quattro porta materiali e imbottitura generosa.',
                'price' => 69.95,
                'img' => 'bd-momentum.jpg',
                'qta' => 15
            ],
            [
                'name' => 'Petzl Corax',
                'description' => 'Imbracatura completa ideale per arrampicata sportiva e vie lunghe. Doppia fibbia DoubleBack per regolazione precisa.',
                'price' => 79.90,
                'img' => 'petzl-corax.jpg',
                'qta' => 12
            ],
            [
                'name' => 'Arc\'teryx AR-395a',
                'description' => 'Imbracatura alpinistica leggera e minimalista. Design warp strength per massima resistenza.',
                'price' => 159.00,
                'img' => 'arcteryx-ar395.jpg',
                'qta' => 8
            ],
            [
                'name' => 'Edelrid Jay III',
                'description' => 'Imbracatura entry-level con ottimo rapporto qualità-prezzo. Ideale per palestra e falesia.',
                'price' => 54.95,
                'img' => 'edelrid-jay.jpg',
                'qta' => 20
            ],
            [
                'name' => 'Camp Energy Nova',
                'description' => 'Imbracatura da competizione ultraleggera. Solo 300 grammi per massima libertà di movimento.',
                'price' => 89.90,
                'img' => 'camp-energy.jpg',
                'qta' => 10
            ],

            // ========== SCARPETTE ==========
            [
                'name' => 'La Sportiva Solution',
                'description' => 'Scarpetta da boulder e competizione con suola P3 e tomaia No-Edge. Massima sensibilità e precisione.',
                'price' => 189.00,
                'img' => 'solution.jpg',
                'qta' => 18
            ],
            [
                'name' => 'Scarpa Instinct VSR',
                'description' => 'Scarpetta versatile con chiusura a velcro. Perfetta per boulder, strapiombi e tetti.',
                'price' => 169.00,
                'img' => 'instinct-vsr.jpg',
                'qta' => 14
            ],
            [
                'name' => 'Five Ten Anasazi VCS',
                'description' => 'Scarpetta all-around con suola Stealth C4. Ottima per principianti e vie multipitch.',
                'price' => 139.95,
                'img' => 'anasazi.jpg',
                'qta' => 16
            ],
            [
                'name' => 'Evolv Shaman',
                'description' => 'Scarpetta aggressiva con tallone Love Bump. Ideale per boulder estremo e strapiombi.',
                'price' => 179.00,
                'img' => 'shaman.jpg',
                'qta' => 11
            ],
            [
                'name' => 'Tenaya Oasi',
                'description' => 'Scarpetta comoda per vie lunghe. Sistema di chiusura unico e plantare anatomico.',
                'price' => 149.90,
                'img' => 'tenaya-oasi.jpg',
                'qta' => 13
            ],

            // ========== MOSCHETTONI ==========
            [
                'name' => 'Petzl Spirit',
                'description' => 'Moschettone con ghiera filettata (set da 5). Leggero e compatto, perfetto per rinvii.',
                'price' => 59.90,
                'img' => 'petzl-spirit.jpg',
                'qta' => 25
            ],
            [
                'name' => 'Black Diamond RockLock',
                'description' => 'Moschettone HMS con ghiera a vite. Ideale per assicurazione e longe.',
                'price' => 15.95,
                'img' => 'rocklock.jpg',
                'qta' => 30
            ],
            [
                'name' => 'DMM Shadow',
                'description' => 'Moschettone ultraleggero in Aluminio-Litio. Solo 28 grammi!',
                'price' => 12.50,
                'img' => 'dmm-shadow.jpg',
                'qta' => 22
            ],
            [
                'name' => 'Camp Photon Wire',
                'description' => 'Moschettone con ghiera wire. Apertura rapida e chiusura sicura.',
                'price' => 9.90,
                'img' => 'photon-wire.jpg',
                'qta' => 35
            ],

            // ========== ASSICURATORI ==========
            [
                'name' => 'Petzl GriGri',
                'description' => 'Assicuratore autobloccante iconico. Sicurezza massima e controllo ottimale della discesa.',
                'price' => 119.00,
                'img' => 'grigri.jpg',
                'qta' => 20
            ],
            [
                'name' => 'Black Diamond ATC Pilot',
                'description' => 'Assicuratore a frizione assistita. Leggero e versatile per singola e doppia.',
                'price' => 39.95,
                'img' => 'atc-pilot.jpg',
                'qta' => 18
            ],
            [
                'name' => 'Edelrid Mega Jul',
                'description' => 'Assicuratore per corda singola e doppia. Modalità autobloccante e dinamica.',
                'price' => 34.90,
                'img' => 'mega-jul.jpg',
                'qta' => 15
            ],
            [
                'name' => 'Mammut Smart 2.0',
                'description' => 'Assicuratore autobloccante ultraleggero. Perfetto per alpinismo e multipitch.',
                'price' => 44.90,
                'img' => 'smart.jpg',
                'qta' => 12
            ],

            // ========== CORDE ==========
            [
                'name' => 'Beal Joker 9.1mm 70m',
                'description' => 'Corda singola dry cover. Leggera e resistente, certificata UIAA.',
                'price' => 189.00,
                'img' => 'beal-joker.jpg',
                'qta' => 10
            ],
            [
                'name' => 'Mammut Infinity 9.5mm 60m',
                'description' => 'Corda versatile per arrampicata sportiva. Ottima maneggevolezza.',
                'price' => 169.90,
                'img' => 'infinity.jpg',
                'qta' => 8
            ],
            [
                'name' => 'Edelrid Swift 8.9mm 60m',
                'description' => 'Corda ultraleggera per redpoint. Thermo Shield per massima durata.',
                'price' => 199.00,
                'img' => 'swift.jpg',
                'qta' => 7
            ],

            // ========== MAGNESITE & ACCESSORI ==========
            [
                'name' => 'Petzl Sakab',
                'description' => 'Sacchetto porta magnesite con chiusura a cordino. Volume 1.5 litri.',
                'price' => 19.90,
                'img' => 'sakab.jpg',
                'qta' => 25
            ],
            [
                'name' => 'Black Diamond White Gold 200g',
                'description' => 'Magnesite in polvere purissima. Non secca la pelle.',
                'price' => 8.90,
                'img' => 'white-gold.jpg',
                'qta' => 40
            ],
            [
                'name' => 'Friction Labs Secret Stuff',
                'description' => 'Magnesite premium chunky. Texture superiore per massima presa.',
                'price' => 14.90,
                'img' => 'secret-stuff.jpg',
                'qta' => 30
            ],
            [
                'name' => 'Ocun Crack Gloves',
                'description' => 'Guanti per crack climbing. Protezione gomiti e dorso mani.',
                'price' => 34.90,
                'img' => 'crack-gloves.jpg',
                'qta' => 12
            ],

            // ========== CASCO ==========
            [
                'name' => 'Petzl Meteor',
                'description' => 'Casco ultraleggero solo 226g. Ventilazione ottimale e comfort estremo.',
                'price' => 89.90,
                'img' => 'meteor.jpg',
                'qta' => 15
            ],
            [
                'name' => 'Black Diamond Half Dome',
                'description' => 'Casco versatile per arrampicata e alpinismo. Robusto e confortevole.',
                'price' => 69.95,
                'img' => 'half-dome.jpg',
                'qta' => 18
            ],
            [
                'name' => 'Mammut Wall Rider',
                'description' => 'Casco specifico per arrampicata sportiva. Super ventilato.',
                'price' => 79.90,
                'img' => 'wall-rider.jpg',
                'qta' => 14
            ],

            // ========== FRIEND & NUTS ==========
            [
                'name' => 'Black Diamond Camalot C4 Set',
                'description' => 'Set completo di friend (6 pezzi). Standard mondiale per protezioni mobili.',
                'price' => 359.00,
                'img' => 'camalot-set.jpg',
                'qta' => 5
            ],
            [
                'name' => 'DMM Wallnut Set',
                'description' => 'Set dadi passivi (set 11 pezzi). Leggeri e affidabili.',
                'price' => 89.90,
                'img' => 'wallnuts.jpg',
                'qta' => 10
            ],

            // ========== QUICKDRAW (RINVII) ==========
            [
                'name' => 'Petzl Spirit Express 12cm (x6)',
                'description' => 'Set 6 rinvii con moschettoni Spirit. Fettuccia Dyneema 12cm.',
                'price' => 119.90,
                'img' => 'spirit-express.jpg',
                'qta' => 12
            ],
            [
                'name' => 'Black Diamond Nitron 18cm (x6)',
                'description' => 'Set rinvii wire gate. Leggerissimi e super fluidi.',
                'price' => 109.90,
                'img' => 'nitron.jpg',
                'qta' => 15
            ],

            // ========== LONGE & DAISY CHAIN ==========
            [
                'name' => 'Petzl Dual Connect Adjust',
                'description' => 'Longe regolabile per via ferrata e multipitch. Assorbitore integrato.',
                'price' => 64.90,
                'img' => 'dual-connect.jpg',
                'qta' => 10
            ],
            [
                'name' => 'Metolius PAS 22',
                'description' => 'Personal Anchor System. 22 loops per massima versatilità.',
                'price' => 29.90,
                'img' => 'pas.jpg',
                'qta' => 14
            ],

            // ========== CRASH PAD ==========
            [
                'name' => 'Black Diamond Mondo',
                'description' => 'Materasso da boulder XXL. 122x102cm, foam a doppia densità.',
                'price' => 249.00,
                'img' => 'mondo.jpg',
                'qta' => 6
            ],
            [
                'name' => 'Metolius Session II',
                'description' => 'Crash pad compatto e trasportabile. Perfetto per approcci lunghi.',
                'price' => 179.00,
                'img' => 'session.jpg',
                'qta' => 8
            ],

            // ========== TRAINING ==========
            [
                'name' => 'Metolius Project Board',
                'description' => 'Pan Gullich portatile. 16 listelli regolabili per fingerboard training.',
                'price' => 149.00,
                'img' => 'project-board.jpg',
                'qta' => 7
            ],
            [
                'name' => 'Beastmaker 1000',
                'description' => 'Fingerboard per principianti e intermedi. Prese ergonomiche.',
                'price' => 69.90,
                'img' => 'beastmaker.jpg',
                'qta' => 12
            ],
            [
                'name' => 'Theraband Resistance Band',
                'description' => 'Elastico per allenamento antagonisti. Previene infortuni.',
                'price' => 12.90,
                'img' => 'theraband.jpg',
                'qta' => 25
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('✅ Inseriti ' . count($products) . ' prodotti con successo!');
    }
}