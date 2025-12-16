<?php

namespace Botble\ProductSpefication\Tables;

use Botble\ProductSpefication\Models\SpecificationAttributes;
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

class SpecificationAttributesTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(SpecificationAttributes::class)
            ->addHeaderAction(CreateHeaderAction::make()->route('specification_attributes.create'))
            ->addActions([
                EditAction::make()->route('specification_attributes.edit'),
                DeleteAction::make()->route('specification_attributes.destroy'),
            ])
            ->addColumns([
                IdColumn::make(),
                NameColumn::make()->route('specification_attributes.edit'),
                CreatedAtColumn::make(),
                StatusColumn::make(),
            ])
            ->addBulkActions([
                DeleteBulkAction::make()->permission('specification_attributes.destroy'),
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
