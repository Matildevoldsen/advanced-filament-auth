<?php

namespace App\Filament\Pages\Auth;

use DiogoGPinto\AuthUIEnhancer\Pages\Auth\Concerns\HasCustomLayout;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Checkbox;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class Register extends BaseRegister
{
    use HasCustomLayout;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            $this->getTermsFormComponent(),
        ]);
    }

    protected function getTermsFormComponent(): Component
    {
        return Checkbox::make('terms')
            ->validationAttribute('terms and conditions')
            ->label(fn () => new HtmlString(
                'I accept the <a class="underline text-primary-600 hover:text-primary-500" href="/terms" target="_blank">terms and conditions</a>'
            ))
            ->accepted()
            ->required();
    }
}
