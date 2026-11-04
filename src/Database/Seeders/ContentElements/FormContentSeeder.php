<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\ContentElements;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Form\Database\Seeders\Blocks\FormBlockSeeder;
use Narsil\Cms\Form\Models\Form;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Pages\PageNode;
use Narsil\Demo\Database\Seeders\Forms\ContactFormSeeder;

#endregion

final class FormContentSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return array<string,mixed>
     */
    public function run(): array
    {
        $form = new ContactFormSeeder()->run();
        $block = new FormBlockSeeder()->run();

        return [
            PageNode::BLOCK_ID => $block->{Block::ID},
            PageNode::RELATION_CHILDREN => [
                FormBlockSeeder::FORM => $form->{Form::ATTRIBUTE_IDENTIFIER},
            ],
        ];
    }

    #endregion
}
