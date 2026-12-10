<?php

declare(strict_types=1);

namespace Modules\Notify\Factories;

use Exception;
use Illuminate\Support\Facades\Config;
<<<<<<< HEAD
use Modules\Notify\Contracts\TelegramProviderActionInterface;
=======
use Modules\Notify\Contracts\TelegramProviderActionContract;
>>>>>>> laraxot/dev
use Webmozart\Assert\Assert;

/**
 * Factory per la creazione di azioni Telegram.
 *
 * Questa factory centralizza la logica di selezione del driver Telegram
 * e la creazione dell'azione corrispondente, seguendo il pattern Factory.
<<<<<<< HEAD
=======
 *
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
>>>>>>> laraxot/dev
 */
final class TelegramActionFactory
{
    /**
     * Crea un'azione Telegram basata sul driver specificato o su quello predefinito.
     * Utilizza una formula per calcolare il nome della classe dell'azione.
     *
     * @param  string|null  $driver  Driver Telegram da utilizzare (se null, viene utilizzato quello predefinito)
<<<<<<< HEAD
     * @return TelegramProviderActionInterface Azione Telegram corrispondente al driver
     *
     * @throws Exception Se il driver specificato non è supportato o la classe non esiste
     */
    public function create(?string $driver = null): TelegramProviderActionInterface
=======
     * @return TelegramProviderActionContract Azione Telegram corrispondente al driver
     *
     * @throws Exception Se il driver specificato non è supportato o la classe non esiste
     */
    public function create(?string $driver = null): TelegramProviderActionContract
>>>>>>> laraxot/dev
    {
        $driver ??= Config::get('telegram.default', 'official');

        // Normalizza il nome del driver (prima lettera maiuscola, il resto minuscolo)
        $normalizedDriver = ucfirst(strtolower(is_string($driver) ? $driver : ''));

        // Costruisci il nome completo della classe
        $className = "\\Modules\\Notify\\Actions\\Telegram\\Send{$normalizedDriver}TelegramAction";

        // Verifica se la classe esiste
        if (! class_exists($className)) {
            throw new Exception(
                'Unsupported Telegram driver: '.
                (is_string($driver) ? $driver : '').
                    ". Class {$className} not found.",
            );
        }

        // Verifica se la classe implementa l'interfaccia richiesta
<<<<<<< HEAD
        if (! is_subclass_of($className, TelegramProviderActionInterface::class)) {
            throw new Exception("Class {$className} does not implement TelegramProviderActionInterface.");
        }

        $instance = app($className);
        Assert::isInstanceOf($instance, TelegramProviderActionInterface::class);
=======
        if (! is_subclass_of($className, TelegramProviderActionContract::class)) {
            throw new Exception("Class {$className} does not implement TelegramProviderActionContract.");
        }

        $instance = app($className);
        Assert::isInstanceOf($instance, TelegramProviderActionContract::class);
>>>>>>> laraxot/dev

        return $instance;
    }
}
