<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jiaozi'],
            [
                'title' => 'Jiaozi',
                'happened_on' => 'New Year\'s Eve',
                'place' => 'North China',
                'summary' => 'Dumplings folded at home on the night of the 16th of February in 2026.',
                'practice' => 'The fold is the family\'s, not a restaurant specification.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Mooncakes'],
            [
                'title' => 'Mooncakes',
                'happened_on' => '25 September 2026',
                'place' => 'China',
                'summary' => 'Filled pastries shared at Mid-Autumn. Lotus, five-kernel, and salted yolk are common; the mould is local.',
                'practice' => 'Give them in even numbers in many Han households. Confirm before you buy a box for a gift.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Zongzi'],
            [
                'title' => 'Zongzi',
                'happened_on' => '19 June 2026',
                'place' => 'China',
                'summary' => 'Glutinous rice wrapped in leaves for the Dragon Boat Festival. Sweet and savoury styles both exist.',
                'practice' => 'Do not publish one provincial filling as the national recipe.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Family register'],
            [
                'title' => 'Family register',
                'happened_on' => 'The household',
                'place' => 'East Asia',
                'summary' => 'A genealogy here is names the family agrees to write down: person, place, and the festival they kept.',
                'practice' => 'Sample rows are fiction. Do not import a private register you do not hold.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Chinese wedding tea'],
            [
                'title' => 'Chinese wedding tea',
                'happened_on' => 'The ceremony day',
                'place' => 'Han households',
                'summary' => 'Tea is served to parents in many Han weddings. The order of who sits is the family\'s.',
                'practice' => 'Ask the couple. A hotel package is not the rite.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Spring Festival'],
            [
                'title' => 'Spring Festival',
                'happened_on' => '17 February 2026',
                'place' => 'China',
                'summary' => 'The first day of the lunar year, a Tuesday, opening the Year of the Horse. Beijing\'s holiday runs 15–23 February.',
                'practice' => 'Reunion dinner on New Year\'s Eve, the 16th. Couplets go up before the meal. Red envelopes are for children, not a bill you present to a guest.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
    }
}
