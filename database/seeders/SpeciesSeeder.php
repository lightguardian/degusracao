<?php

namespace Database\Seeders;

use App\Models\Species;
use Illuminate\Database\Seeder;

class SpeciesSeeder extends Seeder
{
    // Lista gerada a partir de LLM
    
    private const SPECIES = [
        'Cachorro' => [
            'SRD (vira-lata)', 'Akita', 'Basset Hound', 'Beagle', 'Bernese', 'Bichon Frisé',
            'Border Collie', 'Boston Terrier', 'Boxer', 'Bulldog Francês', 'Bulldog Inglês', 'Cane Corso',
            'Cavalier King Charles Spaniel', 'Chihuahua', 'Chow Chow', 'Cocker Spaniel', 'Dachshund', 'Dálmata',
            'Dobermann', 'Dogue Alemão', 'Fila Brasileiro', 'Golden Retriever', 'Husky Siberiano', 'Jack Russell Terrier',
            'Labrador Retriever', 'Lhasa Apso', 'Lulu da Pomerânia', 'Maltês', 'Pastor Alemão', 'Pastor Belga Malinois',
            'Pequinês', 'Pinscher', 'Pit Bull', 'Poodle', 'Pug', 'Rottweiler',
            'Samoieda', 'Schnauzer', 'Shiba Inu', 'Shih Tzu', 'Terrier Brasileiro', 'Weimaraner',
            'West Highland White Terrier', 'Yorkshire Terrier',
        ],
        'Gato' => [
            'SRD (vira-lata)', 'Abissínio', 'American Shorthair', 'Angorá', 'Azul Russo', 'Bengal',
            'Bombay', 'British Shorthair', 'Burmês', 'Chartreux', 'Cornish Rex', 'Devon Rex',
            'Exótico', 'Himalaio', 'Maine Coon', 'Munchkin', 'Norueguês da Floresta', 'Oriental',
            'Persa', 'Ragamuffin', 'Ragdoll', 'Sagrado da Birmânia', 'Savannah', 'Scottish Fold',
            'Siamês', 'Siberiano', 'Somali', 'Sphynx', 'Tonquinês',
        ],
        'Pássaro' => [
            'Agapornis', 'Arara-canindé', 'Cacatua', 'Calopsita', 'Canário-belga', 'Canário-da-terra',
            'Coleiro', 'Curió', 'Diamante-de-Gould', 'Lóris', 'Mandarim', 'Manon',
            'Papagaio-verdadeiro', 'Periquito-australiano', 'Ring-neck', 'Rosela', 'Trinca-ferro',
        ],
        'Cavalo' => [
            'Andaluz', 'Appaloosa', 'Árabe', 'Brasileiro de Hipismo', 'Campolina', 'Crioulo',
            'Frísio', 'Lusitano', 'Mangalarga', 'Mangalarga Marchador', 'Paint Horse', 'Pantaneiro',
            'Percheron', 'Pônei Brasileiro', 'Puro-Sangue Inglês', 'Quarto de Milha', 'Shetland',
        ],
        'Boi' => [
            'Angus', 'Brahman', 'Brangus', 'Canchim', 'Caracu', 'Charolês',
            'Gir', 'Girolando', 'Guzerá', 'Hereford', 'Holandesa', 'Indubrasil',
            'Jersey', 'Limousin', 'Nelore', 'Pardo-Suíço', 'Senepol', 'Simental',
            'Sindi', 'Tabapuã', 'Wagyu',
        ],
        'Ovelha' => [
            'Bergamácia', 'Corriedale', 'Crioula Lanada', 'Dorper', 'Dorset', 'Hampshire Down',
            'Ile de France', 'Lacaune', 'Merino', 'Morada Nova', 'Santa Inês', 'Somalis Brasileira',
            'Suffolk', 'Texel',
        ],
        'Porco' => [
            'Berkshire', 'Canastra', 'Caruncho', 'Duroc', 'Hampshire', 'Landrace',
            'Large White', 'Mini Pig', 'Moura', 'Piau', 'Pietrain', 'Vietnamita',
        ],
        'Galinha' => [
            'Australorp', 'Brahma', 'Caipira', 'Cochinchina', 'Garnisé', 'Índio Gigante',
            'Leghorn', 'Orpington', 'Pescoço Pelado', 'Plymouth Rock', 'Polonesa', 'Rhode Island Red',
            'Sebright', 'Sedosa do Japão', 'Sussex', 'Wyandotte',
        ],
        'Peixe' => [
            'Acará-bandeira', 'Acará-disco', 'Betta', 'Carpa Koi', 'Cascudo', 'Corydoras',
            'Espada', 'Guppy', 'Kinguio', 'Molinésia', 'Neon', 'Oscar',
            'Paulistinha', 'Platy', 'Tetra-negro',
        ],
        'Coelho' => [
            'Anão Holandês', 'Angorá', 'Cabeça de Leão', 'Califórnia', 'Fuzzy Lop', 'Gigante de Flandres',
            'Holandês', 'Holland Lop', 'Hotot', 'Mini Lop', 'Mini Rex', 'Nova Zelândia',
            'Rex',
        ],
        'Hamster' => [
            'Anão Campbell', 'Anão Chinês', 'Anão Russo', 'Roborovski', 'Sírio',
        ],
        'Porquinho-da-índia' => [
            'Abissínio', 'Alpaca', 'Angorá', 'Coronet', 'Crested', 'Inglês',
            'Peruano', 'Rex', 'Sheltie', 'Skinny', 'Teddy', 'Texel',
        ],
        'Tartaruga' => [
            'Cágado-de-barbicha', 'Jabuti-piranga', 'Jabuti-tinga', 'Muçuã', 'Tartaruga-de-orelha-vermelha', 'Tigre-d\'água',
        ],
        'Furão' => [],
        'Chinchila' => [],
    ];

    public function run(): void
    {
        foreach (self::SPECIES as $name => $breeds) {
            $species = Species::create(['name' => $name]);

            foreach ($breeds as $breed) {
                $species->breeds()->create(['name' => $breed]);
            }
        }
    }
}
