<?php

namespace Botble\ProductManager\Tables;

use Botble\ProductManager\Models\ProductOption;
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

class ProductOptionTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(ProductOption::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('product_option.create'))
            ->addActions([
                EditAction::make()->route('product_option.edit'),
                DeleteAction::make()->route('product_option.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('product_option.edit'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('product_option.destroy'),
            ])
            ->addBulkChanges([
                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),
            ])
            ->queryUsing(function (Builder $query) {
                $query->select([
//                    'id',
//                    'name',
//                    'created_at',
//                    'status',
                    'product_options.id',
                    'product_options.name',
                    'product_options.option_type',
                    'product_options.required',
                    'product_options.status',
                    'product_options.created_at',
                    'product_options.updated_at',

                ])
                ->leftJoin('product_option_values', 'product_options.id', '=', 'product_option_values.option_id')
                ->where('product_option_values.is_primary', 1)
                ->groupBy(
                    'product_options.id',
                    'product_options.name',
                    'product_options.option_type',
                    'product_options.required',
                    'product_options.status',
                    'product_options.created_at',
                    'product_options.updated_at',
                );
            });
    }
}
