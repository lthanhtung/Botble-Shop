<?php

namespace Botble\CategoryProduct\Tables;

use Botble\CategoryProduct\Models\Categoryproduct;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\Actions\EditAction;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\BulkChanges\CreatedAtBulkChange;
use Botble\Table\BulkChanges\NameBulkChange;
use Botble\Table\BulkChanges\StatusBulkChange;
use Botble\Table\Columns\Column;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\NameColumn;
use Botble\Table\Columns\StatusColumn;
use Botble\Table\HeaderActions\CreateHeaderAction;
use Illuminate\Database\Eloquent\Builder;

class CategoryproductTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(Categoryproduct::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('categoryproduct.create'))
            ->addActions([
                EditAction::make()->route('categoryproduct.edit'),
                DeleteAction::make()->route('categoryproduct.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('categoryproduct.edit'),
                Column::make('description'),
                Column::make('parent_name')->label('Category parent'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('categoryproduct.destroy'),
            ])
            ->addBulkChanges([
                NameBulkChange::make(),
                StatusBulkChange::make(),
                CreatedAtBulkChange::make(),
            ])
            ->queryUsing(function (Builder $query) {
                $query
                    ->leftJoin('categoryproducts as parent','parent.id','=','categoryproducts.parent_id')
                    ->select([
                    'categoryproducts.id',
                    'categoryproducts.name',
                    'categoryproducts.parent_id',
                    'parent.name as parent_name',
                    'categoryproducts.created_at',
                    'categoryproducts.description',
                    'categoryproducts.status',
                ]);
            });
    }
}
