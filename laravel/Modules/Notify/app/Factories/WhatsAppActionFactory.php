<?php

declare(strict_types=1);

namespace Modules\Notify\Factories;

use Exception;
use Illuminate\Support\Facades\Config;
<<<<<<< HEAD
use Modules\Notify\Contracts\WhatsAppProviderActionInterface;
=======
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
>>>>>>> laraxot/dev
use Webmozart\Assert\Assert;

use function Safe\preg_replace;

/**
 * Factory per la creazione di azioni WhatsApp.
 *
 * Questa factory centralizza la logica di selezione del driver WhatsApp
 * e la creazione dell'azione corrispondente, seguendo il pattern Factory.
<<<<<<< HEAD
=======
 *
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
>>>>>>> laraxot/dev
 */
final class WhatsAppActionFactory
{
    /**
     * Crea un'azione WhatsApp basata sul driver specificato o su quello predefinito.
     * Utilizza una formula per calcolare il nome della classe dell'azione.
     *
     * @param  string|null  $driver  Driver WhatsApp da utilizzare (se null, viene utilizzato quello predefinito)
<<<<<<< HEAD
     * @return WhatsAppProviderActionInterface Azione WhatsApp corrispondente al driver
     *
     * @throws Exception Se il driver specificato non è supportato o la classe non esiste
     */
    public function create(?string $driver = null): WhatsAppProviderActionInterface
=======
     * @return WhatsAppProviderActionContract Azione WhatsApp corrispondente al driver
     *
     * @throws Exception Se il driver specificato non è supportato o la classe non esiste
     */
    public function create(?string $driver = null): WhatsAppProviderActionContract
>>>>>>> laraxot/dev
    {
        $driver ??= Config::get('whatsapp.default', 'twilio');
        Assert::string($driver, 'Driver must be a string');

        // Gestione speciale per driver con caratteri non alfanumerici (es. 360dialog)
        $normalizedDriverRaw = preg_replace('/[^a-zA-Z0-9]/', '', ucfirst(strtolower($driver)));
        Assert::string($normalizedDriverRaw, 'Failed to normalize driver name');
        $normalizedDriver = $normalizedDriverRaw;

        // Costruisci il nome completo della classe
        $className = "\\Modules\\Notify\\Actions\\WhatsApp\\Send{$normalizedDriver}WhatsAppAction";

        // Verifica se la classe esiste
        if (! class_exists($className)) {
            throw new Exception(
                'Unsupported WhatsApp driver: '.
                $driver.
                    ". Class {$className} not found.",
            );
        }

        // Verifica se la classe implementa l'interfaccia richiesta
<<<<<<< HEAD
        if (! is_subclass_of($className, WhatsAppProviderActionInterface::class)) {
            throw new Exception("Class {$className} does not implement WhatsAppProviderActionInterface.");
        }

        $instance = app($className);
        Assert::isInstanceOf($instance, WhatsAppProviderActionInterface::class);

        /** @var WhatsAppProviderActionInterface $instance */
=======
        if (! is_subclass_of($className, WhatsAppProviderActionContract::class)) {
            throw new Exception("Class {$className} does not implement WhatsAppProviderActionContract.");
        }

        $instance = app($className);
        Assert::isInstanceOf($instance, WhatsAppProviderActionContract::class);

        /** @var WhatsAppProviderActionContract $instance */
>>>>>>> laraxot/dev
        return $instance;
    }
}
