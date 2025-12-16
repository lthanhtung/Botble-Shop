<?php

namespace Botble\ProductSpefication\Tables;

use Botble\ProductSpefication\Models\Productspefication;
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

class ProductspeficationTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(Productspefication::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('productspefication.create'))
            ->addActions([
                EditAction::make()->route('productspefication.edit'),
                DeleteAction::make()->route('productspefication.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('productspefication.edit'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('productspefication.destroy'),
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
