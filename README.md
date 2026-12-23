<p align="center"><a href="https://www.concept24.ro" target="_blank"><img src="https://www.concept24.ro/images/settings/cRMRwgu8VIrFOtTQYJbAOzRkhV8jdMOL8Yy7qQcJ.png" width="400" alt="C24 CMS"></a></p>

# Text Edit Index

A Laravel Nova field that lets you edit a text or numeric attribute directly in the resource list, without opening the edit form.

## Requirements

| | Versions |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 9 – 13 |
| Laravel Nova | 4 and 5 |

## Installation

```bash
composer require concept24/text-edit-index
```

The service provider is discovered automatically; there is nothing to publish.

## Usage

```php
use Concept24\TextEditIndex\TextEditIndex;
use Laravel\Nova\Fields\Number;

public function fields(NovaRequest $request)
{
    return [
        // the input in the list
        TextEditIndex::make(__('Price'), 'price')
            ->withMeta([
                'objID'      => $this->id,   // id of the record
                'field'      => 'price',     // attribute to save
                'type'       => 'number',    // type of the HTML input
                'value_type' => 'number',    // server side check, see below
            ])
            ->onlyOnIndex(),

        // the usual field in the form
        Number::make(__('Price'), 'price')->onlyOnForms(),
    ];
}
```

| `value_type` | Accepted values |
|---|---|
| `number` | digits and a decimal separator (a comma is saved as a dot) |
| `negative_number` | the same, with an optional minus sign |
| not set | any text |

## How saving works

The input posts to `/concept24/text-edit-index/update/{resource}`, where `{resource}` is the URI key of the Nova resource. The change is saved only if:

- the user is logged in to Nova;
- the resource policy allows the user to update that record (otherwise 403);
- the attribute is shown as a `TextEditIndex` field in the list of that resource (otherwise 422).

The `value_type` check comes from the field definition, not from the request. Other rules of the resource are not applied.

## Versions

| Version | Changes |
|---|---|
| 3.0.3 | Works on both Nova 4 and Nova 5 |
| 3.0.2 | Laravel 13; Nova 5 only |

## License

MIT
