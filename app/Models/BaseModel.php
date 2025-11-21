<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class BaseModel extends Model
{
    /**
     * Override newCollection to lowercase keys automatically
     */
    public function newCollection(array $models = [])
    {
        $collection = parent::newCollection($models);

        return $collection->map(function ($item) {
            return (object) array_change_key_case((array) $item, CASE_LOWER);
        });
    }

    /**
     * Override newFromBuilder to lowercase keys for single objects
     */
    public function newFromBuilder($attributes = [], $connection = null)
    {
        $attributes = array_change_key_case((array) $attributes, CASE_LOWER);
        return parent::newFromBuilder($attributes, $connection);
    }
}
