<?php

namespace App\Providers;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use HaydenPierce\ClassFinder\ClassFinder;
use Illuminate\Support\ServiceProvider;
use ReflectionClass;

class ActionServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ClassFinder::disablePSR4Vendors();

        $classes = ClassFinder::getClassesInNamespace(
            namespace: 'App\\Actions',
            options: ClassFinder::RECURSIVE_MODE,
        );

        $contracts = collect($classes)->filter(
            fn (string $className): bool => (new ReflectionClass($className))->isInterface(),
        );

        foreach ($contracts as $contract) {
            $this->bindContract($contract);
        }
    }

    protected function bindContract(string $contract): void
    {
        $path = str($contract)->explode('\\');
        $className = str($path->pop())
            ->snake()
            ->explode('_')
            ->map(
                fn (string $word, int $index): string => $index === 0 ?
                    str($word)->singular()->ucfirst()->toString() :
                    str($word)->ucfirst()->toString(),
            )
            ->implode(value: '');
        $path->pop();

        $classNamespace = $path->push($className)->implode(value: '\\');

        $this->app->bind($contract, $classNamespace);
    }

    public function boot(): void
    {
        SpatieMediaLibraryFileUpload::configureUsing(
            fn (SpatieMediaLibraryFileUpload $component) => $component
                ->multiple()
                ->maxFiles(1),
        );

        TextInput::configureUsing(
            fn (TextInput $component) => $component->maxLength(255),
        );
    }
}
