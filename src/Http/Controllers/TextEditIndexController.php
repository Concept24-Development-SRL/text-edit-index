<?php

namespace Concept24\TextEditIndex\Http\Controllers;

use App\Http\Controllers\Controller;
use Concept24\TextEditIndex\TextEditIndex;
use Illuminate\Support\Str;
use Laravel\Nova\Http\Requests\NovaRequest;

class TextEditIndexController extends Controller
{
    /**
     * Updates one inline-editable attribute of a record of the Nova resource named in the route.
     *
     * Only attributes that the resource itself exposes as a TextEditIndex field on its index can be written,
     * and only by users whose policy allows updating the record.
     */
    public function update(NovaRequest $request)
    {
        $resourceClass = $request->resource();
        $attribute     = (string) $request->input('field');

        $model = $request->model()->newQuery()->find($request->input('id'));

        if (! $model) {
            return response([
                'success' => false,
                'message' => "Campul {$request->fieldName} nu a putut fi actualizat deoarece inregistrarea nu mai exista.",
            ], 500);
        }

        $resource = new $resourceClass($model);

        abort_unless($resource->authorizedToUpdate($request), 403);

        $field = $resource->buildAvailableFields($request, ['fieldsForIndex'])->first(
            fn ($candidate) => $candidate instanceof TextEditIndex && $candidate->attribute === $attribute
        );

        abort_if($field === null, 422, 'Campul nu poate fi editat inline.');

        $value     = $request->input('value');
        $valueType = $field->meta['value_type'] ?? null;
        $invalid   = collect();

        if ($valueType == 'number' && ! empty($value)) {
            $value   = Str::replace(',', '.', $value);
            $invalid = Str::of($value)->matchAll('/[^0-9.]/');
        } elseif ($valueType == 'negative_number' && ! empty($value)) {
            $value   = Str::replace(',', '.', $value);
            $invalid = Str::of($value)->matchAll('/[^0-9.-]/');
        }

        if ($invalid->count() > 0) {
            return response([
                'success' => false,
                'message' => "Campul {$request->fieldName} trebuie sa contina o valoare numerica.",
            ], 500);
        }

        $model->{$attribute} = $value;
        $model->save();

        return response([
            'success' => true,
            'message' => "Campul {$request->fieldName} a fost actualizat cu success.",
            'obj'     => $model,
        ], 200);
    }
}
