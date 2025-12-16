<?php

namespace Botble\ProductManager\Tables;

use Botble\ProductManager\Models\ProductVariants;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\Actions\EditAction;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\BulkChanges\CreatedAtBulkChange;
use Botble\Table\BulkChanges\NameBulkChange;
use Botble\Table\BulkChanges\StatusBulkChange;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\NameColumn;
use Botble\Table\Columns\StatusColumn;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;

class ProductVariantsTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductVariants::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('product_variants.create'))
            ->addActions([
                EditAction::make()->route('product_variants.edit'),
                DeleteAction::make()->route('product_variants.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('product_variants.edit'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('product_variants.destroy'),
            ])
            ->addBulkChanges([
                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),
            ])
            ->queryUsing(function (Builder $query) {
                $query->select([
                    'id',
                    'name',
                    'created_at',
                    'status',
                ]);
            });
    }
}
