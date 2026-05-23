<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CharacterGroup;
use App\Models\Character;

class CharacterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'hiragana' => [
                ['group_name' => 'A Row',  'slug' => 'a-row',  'order' => 1, 'characters' => [
                    ['character' => 'あ', 'romaji' => 'a',  'example_word' => 'あめ',     'example_romaji' => 'ame',     'example_meaning' => 'hujan',   'order' => 1],
                    ['character' => 'い', 'romaji' => 'i',  'example_word' => 'いぬ',     'example_romaji' => 'inu',     'example_meaning' => 'anjing',  'order' => 2],
                    ['character' => 'う', 'romaji' => 'u',  'example_word' => 'うみ',     'example_romaji' => 'umi',     'example_meaning' => 'laut',    'order' => 3],
                    ['character' => 'え', 'romaji' => 'e',  'example_word' => 'えき',     'example_romaji' => 'eki',     'example_meaning' => 'stasiun', 'order' => 4],
                    ['character' => 'お', 'romaji' => 'o',  'example_word' => 'おかし',   'example_romaji' => 'okashi',  'example_meaning' => 'kue',     'order' => 5],
                ]],
                ['group_name' => 'Ka Row', 'slug' => 'ka-row', 'order' => 2, 'characters' => [
                    ['character' => 'か', 'romaji' => 'ka', 'example_word' => 'かさ',     'example_romaji' => 'kasa',    'example_meaning' => 'payung',  'order' => 1],
                    ['character' => 'き', 'romaji' => 'ki', 'example_word' => 'きって',   'example_romaji' => 'kitte',   'example_meaning' => 'perangko','order' => 2],
                    ['character' => 'く', 'romaji' => 'ku', 'example_word' => 'くも',     'example_romaji' => 'kumo',    'example_meaning' => 'awan',    'order' => 3],
                    ['character' => 'け', 'romaji' => 'ke', 'example_word' => 'けむり',   'example_romaji' => 'kemuri',  'example_meaning' => 'asap',    'order' => 4],
                    ['character' => 'こ', 'romaji' => 'ko', 'example_word' => 'こえ',     'example_romaji' => 'koe',     'example_meaning' => 'suara',   'order' => 5],
                ]],
                ['group_name' => 'Sa Row', 'slug' => 'sa-row', 'order' => 3, 'characters' => [
                    ['character' => 'さ', 'romaji' => 'sa', 'example_word' => 'さかな',   'example_romaji' => 'sakana',  'example_meaning' => 'ikan',    'order' => 1],
                    ['character' => 'し', 'romaji' => 'shi','example_word' => 'しお',     'example_romaji' => 'shio',    'example_meaning' => 'garam',   'order' => 2],
                    ['character' => 'す', 'romaji' => 'su', 'example_word' => 'すし',     'example_romaji' => 'sushi',   'example_meaning' => 'sushi',   'order' => 3],
                    ['character' => 'せ', 'romaji' => 'se', 'example_word' => 'せんせい', 'example_romaji' => 'sensei',  'example_meaning' => 'guru',    'order' => 4],
                    ['character' => 'そ', 'romaji' => 'so', 'example_word' => 'そら',     'example_romaji' => 'sora',    'example_meaning' => 'langit',  'order' => 5],
                ]],
                ['group_name' => 'Ta Row', 'slug' => 'ta-row', 'order' => 4, 'characters' => [
                    ['character' => 'た', 'romaji' => 'ta', 'example_word' => 'たこ',     'example_romaji' => 'tako',    'example_meaning' => 'gurita',  'order' => 1],
                    ['character' => 'ち', 'romaji' => 'chi','example_word' => 'ちず',     'example_romaji' => 'chizu',   'example_meaning' => 'peta',    'order' => 2],
                    ['character' => 'つ', 'romaji' => 'tsu','example_word' => 'つき',     'example_romaji' => 'tsuki',   'example_meaning' => 'bulan',   'order' => 3],
                    ['character' => 'て', 'romaji' => 'te', 'example_word' => 'てがみ',   'example_romaji' => 'tegami',  'example_meaning' => 'surat',   'order' => 4],
                    ['character' => 'と', 'romaji' => 'to', 'example_word' => 'とり',     'example_romaji' => 'tori',    'example_meaning' => 'burung',  'order' => 5],
                ]],
                ['group_name' => 'Na Row', 'slug' => 'na-row', 'order' => 5, 'characters' => [
                    ['character' => 'な', 'romaji' => 'na', 'example_word' => 'なつ',     'example_romaji' => 'natsu',   'example_meaning' => 'musim panas', 'order' => 1],
                    ['character' => 'に', 'romaji' => 'ni', 'example_word' => 'にく',     'example_romaji' => 'niku',    'example_meaning' => 'daging',  'order' => 2],
                    ['character' => 'ぬ', 'romaji' => 'nu', 'example_word' => 'ぬの',     'example_romaji' => 'nuno',    'example_meaning' => 'kain',    'order' => 3],
                    ['character' => 'ね', 'romaji' => 'ne', 'example_word' => 'ねこ',     'example_romaji' => 'neko',    'example_meaning' => 'kucing',  'order' => 4],
                    ['character' => 'の', 'romaji' => 'no', 'example_word' => 'のり',     'example_romaji' => 'nori',    'example_meaning' => 'rumput laut', 'order' => 5],
                ]],
                ['group_name' => 'Ha Row', 'slug' => 'ha-row', 'order' => 6, 'characters' => [
                    ['character' => 'は', 'romaji' => 'ha', 'example_word' => 'はな',     'example_romaji' => 'hana',    'example_meaning' => 'bunga',   'order' => 1],
                    ['character' => 'ひ', 'romaji' => 'hi', 'example_word' => 'ひと',     'example_romaji' => 'hito',    'example_meaning' => 'orang',   'order' => 2],
                    ['character' => 'ふ', 'romaji' => 'fu', 'example_word' => 'ふね',     'example_romaji' => 'fune',    'example_meaning' => 'kapal',   'order' => 3],
                    ['character' => 'へ', 'romaji' => 'he', 'example_word' => 'へや',     'example_romaji' => 'heya',    'example_meaning' => 'kamar',   'order' => 4],
                    ['character' => 'ほ', 'romaji' => 'ho', 'example_word' => 'ほし',     'example_romaji' => 'hoshi',   'example_meaning' => 'bintang', 'order' => 5],
                ]],
                ['group_name' => 'Ma Row', 'slug' => 'ma-row', 'order' => 7, 'characters' => [
                    ['character' => 'ま', 'romaji' => 'ma', 'example_word' => 'まち',     'example_romaji' => 'machi',   'example_meaning' => 'kota',    'order' => 1],
                    ['character' => 'み', 'romaji' => 'mi', 'example_word' => 'みず',     'example_romaji' => 'mizu',    'example_meaning' => 'air',     'order' => 2],
                    ['character' => 'む', 'romaji' => 'mu', 'example_word' => 'むし',     'example_romaji' => 'mushi',   'example_meaning' => 'serangga','order' => 3],
                    ['character' => 'め', 'romaji' => 'me', 'example_word' => 'めがね',   'example_romaji' => 'megane',  'example_meaning' => 'kacamata','order' => 4],
                    ['character' => 'も', 'romaji' => 'mo', 'example_word' => 'もり',     'example_romaji' => 'mori',    'example_meaning' => 'hutan',   'order' => 5],
                ]],
                ['group_name' => 'Ya Row', 'slug' => 'ya-row', 'order' => 8, 'characters' => [
                    ['character' => 'や', 'romaji' => 'ya', 'example_word' => 'やま',     'example_romaji' => 'yama',    'example_meaning' => 'gunung',  'order' => 1],
                    ['character' => 'ゆ', 'romaji' => 'yu', 'example_word' => 'ゆき',     'example_romaji' => 'yuki',    'example_meaning' => 'salju',   'order' => 2],
                    ['character' => 'よ', 'romaji' => 'yo', 'example_word' => 'よる',     'example_romaji' => 'yoru',    'example_meaning' => 'malam',   'order' => 3],
                ]],
                ['group_name' => 'Ra Row', 'slug' => 'ra-row', 'order' => 9, 'characters' => [
                    ['character' => 'ら', 'romaji' => 'ra', 'example_word' => 'らじお',   'example_romaji' => 'rajio',   'example_meaning' => 'radio',   'order' => 1],
                    ['character' => 'り', 'romaji' => 'ri', 'example_word' => 'りんご',   'example_romaji' => 'ringo',   'example_meaning' => 'apel',    'order' => 2],
                    ['character' => 'る', 'romaji' => 'ru', 'example_word' => 'るす',     'example_romaji' => 'rusu',    'example_meaning' => 'tidak ada di rumah', 'order' => 3],
                    ['character' => 'れ', 'romaji' => 're', 'example_word' => 'れいぞうこ','example_romaji' => 'reizouko','example_meaning' => 'kulkas',  'order' => 4],
                    ['character' => 'ろ', 'romaji' => 'ro', 'example_word' => 'ろうそく', 'example_romaji' => 'rousoku', 'example_meaning' => 'lilin',   'order' => 5],
                ]],
                ['group_name' => 'Wa Row', 'slug' => 'wa-row', 'order' => 10, 'characters' => [
                    ['character' => 'わ', 'romaji' => 'wa', 'example_word' => 'わたし',   'example_romaji' => 'watashi', 'example_meaning' => 'saya',    'order' => 1],
                    ['character' => 'を', 'romaji' => 'wo', 'example_word' => 'をかし',   'example_romaji' => 'wokashi', 'example_meaning' => 'partikel objek', 'order' => 2],
                    ['character' => 'ん', 'romaji' => 'n',  'example_word' => 'ほん',     'example_romaji' => 'hon',     'example_meaning' => 'buku',    'order' => 3],
                ]],
            ],

            'katakana' => [
                ['group_name' => 'A Row',  'slug' => 'a-row',  'order' => 1, 'characters' => [
                    ['character' => 'ア', 'romaji' => 'a',  'example_word' => 'アイス',   'example_romaji' => 'aisu',    'example_meaning' => 'es krim',  'order' => 1],
                    ['character' => 'イ', 'romaji' => 'i',  'example_word' => 'イヌ',     'example_romaji' => 'inu',     'example_meaning' => 'anjing',   'order' => 2],
                    ['character' => 'ウ', 'romaji' => 'u',  'example_word' => 'ウサギ',   'example_romaji' => 'usagi',   'example_meaning' => 'kelinci',  'order' => 3],
                    ['character' => 'エ', 'romaji' => 'e',  'example_word' => 'エアコン', 'example_romaji' => 'eakon',   'example_meaning' => 'AC',       'order' => 4],
                    ['character' => 'オ', 'romaji' => 'o',  'example_word' => 'オレンジ', 'example_romaji' => 'orenji',  'example_meaning' => 'jeruk',    'order' => 5],
                ]],
                ['group_name' => 'Ka Row', 'slug' => 'ka-row', 'order' => 2, 'characters' => [
                    ['character' => 'カ', 'romaji' => 'ka', 'example_word' => 'カメラ',   'example_romaji' => 'kamera',  'example_meaning' => 'kamera',   'order' => 1],
                    ['character' => 'キ', 'romaji' => 'ki', 'example_word' => 'キー',     'example_romaji' => 'kii',     'example_meaning' => 'kunci',    'order' => 2],
                    ['character' => 'ク', 'romaji' => 'ku', 'example_word' => 'クラス',   'example_romaji' => 'kurasu',  'example_meaning' => 'kelas',    'order' => 3],
                    ['character' => 'ケ', 'romaji' => 'ke', 'example_word' => 'ケーキ',   'example_romaji' => 'keeki',   'example_meaning' => 'kue',      'order' => 4],
                    ['character' => 'コ', 'romaji' => 'ko', 'example_word' => 'コーヒー', 'example_romaji' => 'koohii',  'example_meaning' => 'kopi',     'order' => 5],
                ]],
                ['group_name' => 'Sa Row', 'slug' => 'sa-row', 'order' => 3, 'characters' => [
                    ['character' => 'サ', 'romaji' => 'sa', 'example_word' => 'サッカー', 'example_romaji' => 'sakkaa',  'example_meaning' => 'sepak bola','order' => 1],
                    ['character' => 'シ', 'romaji' => 'shi','example_word' => 'シャツ',   'example_romaji' => 'shatsu',  'example_meaning' => 'kemeja',   'order' => 2],
                    ['character' => 'ス', 'romaji' => 'su', 'example_word' => 'スポーツ', 'example_romaji' => 'supootsu','example_meaning' => 'olahraga', 'order' => 3],
                    ['character' => 'セ', 'romaji' => 'se', 'example_word' => 'セーター', 'example_romaji' => 'seetaa',  'example_meaning' => 'sweater',  'order' => 4],
                    ['character' => 'ソ', 'romaji' => 'so', 'example_word' => 'ソファ',   'example_romaji' => 'sofa',    'example_meaning' => 'sofa',     'order' => 5],
                ]],
                ['group_name' => 'Ta Row', 'slug' => 'ta-row', 'order' => 4, 'characters' => [
                    ['character' => 'タ', 'romaji' => 'ta', 'example_word' => 'タクシー', 'example_romaji' => 'takushii','example_meaning' => 'taksi',    'order' => 1],
                    ['character' => 'チ', 'romaji' => 'chi','example_word' => 'チーズ',   'example_romaji' => 'chiizu',  'example_meaning' => 'keju',     'order' => 2],
                    ['character' => 'ツ', 'romaji' => 'tsu','example_word' => 'ツアー',   'example_romaji' => 'tsuaa',   'example_meaning' => 'tur',      'order' => 3],
                    ['character' => 'テ', 'romaji' => 'te', 'example_word' => 'テレビ',   'example_romaji' => 'terebi',  'example_meaning' => 'televisi', 'order' => 4],
                    ['character' => 'ト', 'romaji' => 'to', 'example_word' => 'トマト',   'example_romaji' => 'tomato',  'example_meaning' => 'tomat',    'order' => 5],
                ]],
                ['group_name' => 'Na Row', 'slug' => 'na-row', 'order' => 5, 'characters' => [
                    ['character' => 'ナ', 'romaji' => 'na', 'example_word' => 'ナイフ',   'example_romaji' => 'naifu',   'example_meaning' => 'pisau',    'order' => 1],
                    ['character' => 'ニ', 'romaji' => 'ni', 'example_word' => 'ニュース', 'example_romaji' => 'nyuusu',  'example_meaning' => 'berita',   'order' => 2],
                    ['character' => 'ヌ', 'romaji' => 'nu', 'example_word' => 'ヌードル', 'example_romaji' => 'nuudoru', 'example_meaning' => 'mie',      'order' => 3],
                    ['character' => 'ネ', 'romaji' => 'ne', 'example_word' => 'ネクタイ', 'example_romaji' => 'nekutai', 'example_meaning' => 'dasi',     'order' => 4],
                    ['character' => 'ノ', 'romaji' => 'no', 'example_word' => 'ノート',   'example_romaji' => 'nooto',   'example_meaning' => 'buku catatan','order' => 5],
                ]],
                ['group_name' => 'Ha Row', 'slug' => 'ha-row', 'order' => 6, 'characters' => [
                    ['character' => 'ハ', 'romaji' => 'ha', 'example_word' => 'ハンバーガー','example_romaji' => 'hanbaagaa','example_meaning' => 'burger', 'order' => 1],
                    ['character' => 'ヒ', 'romaji' => 'hi', 'example_word' => 'ヒーター', 'example_romaji' => 'hiitaa',  'example_meaning' => 'pemanas', 'order' => 2],
                    ['character' => 'フ', 'romaji' => 'fu', 'example_word' => 'フルーツ', 'example_romaji' => 'furuutsu','example_meaning' => 'buah',    'order' => 3],
                    ['character' => 'ヘ', 'romaji' => 'he', 'example_word' => 'ヘルメット','example_romaji' => 'herumetto','example_meaning' => 'helm',   'order' => 4],
                    ['character' => 'ホ', 'romaji' => 'ho', 'example_word' => 'ホテル',   'example_romaji' => 'hoteru',  'example_meaning' => 'hotel',   'order' => 5],
                ]],
                ['group_name' => 'Ma Row', 'slug' => 'ma-row', 'order' => 7, 'characters' => [
                    ['character' => 'マ', 'romaji' => 'ma', 'example_word' => 'マンガ',   'example_romaji' => 'manga',   'example_meaning' => 'komik',   'order' => 1],
                    ['character' => 'ミ', 'romaji' => 'mi', 'example_word' => 'ミルク',   'example_romaji' => 'miruku',  'example_meaning' => 'susu',    'order' => 2],
                    ['character' => 'ム', 'romaji' => 'mu', 'example_word' => 'ムービー', 'example_romaji' => 'muubii',  'example_meaning' => 'film',    'order' => 3],
                    ['character' => 'メ', 'romaji' => 'me', 'example_word' => 'メール',   'example_romaji' => 'meeru',   'example_meaning' => 'email',   'order' => 4],
                    ['character' => 'モ', 'romaji' => 'mo', 'example_word' => 'モデル',   'example_romaji' => 'moderu',  'example_meaning' => 'model',   'order' => 5],
                ]],
                ['group_name' => 'Ya Row', 'slug' => 'ya-row', 'order' => 8, 'characters' => [
                    ['character' => 'ヤ', 'romaji' => 'ya', 'example_word' => 'ヤシ',     'example_romaji' => 'yashi',   'example_meaning' => 'kelapa',  'order' => 1],
                    ['character' => 'ユ', 'romaji' => 'yu', 'example_word' => 'ユニフォーム','example_romaji' => 'yunifoomu','example_meaning' => 'seragam','order' => 2],
                    ['character' => 'ヨ', 'romaji' => 'yo', 'example_word' => 'ヨーグルト','example_romaji' => 'yooguruto','example_meaning' => 'yogurt', 'order' => 3],
                ]],
                ['group_name' => 'Ra Row', 'slug' => 'ra-row', 'order' => 9, 'characters' => [
                    ['character' => 'ラ', 'romaji' => 'ra', 'example_word' => 'ラーメン', 'example_romaji' => 'raamen',  'example_meaning' => 'ramen',   'order' => 1],
                    ['character' => 'リ', 'romaji' => 'ri', 'example_word' => 'リモコン', 'example_romaji' => 'rimokon', 'example_meaning' => 'remote',  'order' => 2],
                    ['character' => 'ル', 'romaji' => 'ru', 'example_word' => 'ルール',   'example_romaji' => 'ruuru',   'example_meaning' => 'aturan',  'order' => 3],
                    ['character' => 'レ', 'romaji' => 're', 'example_word' => 'レストラン','example_romaji' => 'resutoran','example_meaning' => 'restoran','order' => 4],
                    ['character' => 'ロ', 'romaji' => 'ro', 'example_word' => 'ロボット', 'example_romaji' => 'robotto', 'example_meaning' => 'robot',   'order' => 5],
                ]],
                ['group_name' => 'Wa Row', 'slug' => 'wa-row', 'order' => 10, 'characters' => [
                    ['character' => 'ワ', 'romaji' => 'wa', 'example_word' => 'ワイン',   'example_romaji' => 'wain',    'example_meaning' => 'anggur',  'order' => 1],
                    ['character' => 'ヲ', 'romaji' => 'wo', 'example_word' => 'ヲタク',   'example_romaji' => 'wotaku',  'example_meaning' => 'otaku',   'order' => 2],
                    ['character' => 'ン', 'romaji' => 'n',  'example_word' => 'パン',     'example_romaji' => 'pan',     'example_meaning' => 'roti',    'order' => 3],
                ]],
            ],
        ];

        foreach ($data as $type => $groups) {
            foreach ($groups as $groupData) {
                $characters = $groupData['characters'];
                unset($groupData['characters']);

                $group = CharacterGroup::create([
                    'type'       => $type,
                    'group_name' => $groupData['group_name'],
                    'slug'       => $groupData['slug'],
                    'order'      => $groupData['order'],
                ]);

                foreach ($characters as $char) {
                    Character::create([
                        'group_id'        => $group->id,
                        'character'       => $char['character'],
                        'romaji'          => $char['romaji'],
                        'example_word'    => $char['example_word'],
                        'example_romaji'  => $char['example_romaji'],
                        'example_meaning' => $char['example_meaning'],
                        'order'           => $char['order'],
                    ]);
                }
            }
        }
    }
}