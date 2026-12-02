<?php

declare(strict_types=1);

namespace Narsil\Demo\Database\Seeders\Templates;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Cms\Database\Seeders\Blocks\AccordionBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\CallToActionBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\HeadlineBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\HeroHeaderBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\MediaBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\NavigationBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\TextBlockSeeder;
use Narsil\Cms\Database\Seeders\Blocks\TextMediaBlockSeeder;
use Narsil\Cms\Form\Database\Seeders\Blocks\FormBlockSeeder;
use Narsil\Cms\Http\Data\Forms\Inputs\BuilderInputData;
use Narsil\Cms\Models\Collections\Block;
use Narsil\Cms\Models\Collections\Field;
use Narsil\Cms\Models\Collections\Template;
use Narsil\Cms\Models\Collections\TemplateTab;
use Narsil\Cms\Models\Collections\TemplateTabElement;
use Narsil\Demo\Database\Seeders\Blocks\ProductListingBlockSeeder;

#endregion

final class StandardTemplateSeeder extends Seeder
{
    #region CONSTANTS

    /**
     * The name of the "content" field.
     *
     * @var string
     */
    public const CONTENT = 'content';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return Template
     */
    public function run(): Template
    {
        $template = Template::firstWhere(Template::HANDLE, 'standard');

        if (!$template)
        {
            $template = $this->createTemplate();
        }

        $this->attachMissingBlocks($template);

        return $template;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Template $template
     *
     * @return void
     */
    private function attachMissingBlocks(Template $template): void
    {
        $field = Field::firstWhere(Field::HANDLE, 'content_builder');
        $tab = $template
            ->tabs()
            ->firstWhere(TemplateTab::HANDLE, 'content');

        if (!$field)
        {
            $field = Field::factory()->create([
                Field::HANDLE => 'content_builder',
                Field::LABEL => 'Content Builder',
                Field::TYPE => BuilderInputData::TYPE,
            ]);
        }

        if (!$tab)
        {
            $tab = $template
                ->tabs()
                ->create([
                    TemplateTab::HANDLE => 'content',
                    TemplateTab::LABEL => 'content',
                ]);
        }

        $tab
            ->fields()
            ->syncWithoutDetaching([
                $field->getKey() => [
                    TemplateTabElement::HANDLE => self::CONTENT,
                    TemplateTabElement::LABEL => 'Content',
                    TemplateTabElement::POSITION => 1,
                ],
            ]);

        $field
            ->blocks()
            ->syncWithoutDetaching(collect($this->getBlocks())->mapWithKeys(function (Block $block): array
            {
                return [$block->getKey() => []];
            })->all());
    }

    /**
     * @return Template
     */
    private function createTemplate(): Template
    {
        return Template::factory()->create([
            Template::HANDLE => 'standard',
            Template::PLURAL => 'Standard pages',
            Template::SINGULAR => 'Standard',
        ]);
    }

    /**
     * @return Block[]
     */
    private function getBlocks(): array
    {
        return collect([
            new AccordionBlockSeeder()->run(),
            new ProductListingBlockSeeder()->run(),
            new CallToActionBlockSeeder()->run(),
            new HeroHeaderBlockSeeder()->run(),
            new HeadlineBlockSeeder()->run(),
            new FormBlockSeeder()->run(),
            new MediaBlockSeeder()->run(),
            new NavigationBlockSeeder()->run(),
            new TextBlockSeeder()->run(),
            new TextMediaBlockSeeder()->run(),
        ])
            ->unique(Block::ID)
            ->values()
            ->all();
    }

    #endregion
}
