<?php

namespace Botble\ProductManager\Tables;

use Botble\ProductManager\Models\ProductAttributeSets;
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

class ProductAttributeSetsTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductAttributeSets::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('product_attribute_sets.create'))
            ->addActions([
                EditAction::make()->route('product_attribute_sets.edit'),
                DeleteAction::make()->route('product_attribute_sets.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('product_attribute_sets.edit'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('product_attribute_sets.destroy'),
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
