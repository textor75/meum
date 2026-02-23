<?php

namespace Meum\App;

use Meum\Config\ConfigFactory;
use Meum\Exception\MeumException;
use Meum\ORM\DB;
use Meum\Request\AbstractRequest;

class Application
{
    private bool $isRunning = false;
    private string $configFactory;
    private ?DB $db = null;

    public function __construct(string $configFactory = ConfigFactory::class)
    {
        if (!is_a($configFactory, ConfigFactory::class, true)) {
            throw new MeumException("Class {$configFactory} must extend " . ConfigFactory::class);
        }

        $this->configFactory = $configFactory;
    }

    public function db(): DB
    {
        if ($this->db === null) {
            $this->db = new DB(($this->configFactory)::getDBConfig());
        }

        return $this->db;
    }

    public function run(?AbstractRequest $request = null): void
    {
        if ($this->isRunning) {
            throw new MeumException('Application is already running');
        }

        $this->isRunning = true;

        $this->execute($request);

        $this->isRunning = false;
    }

    protected function execute(?AbstractRequest $request): void
    {
        echo '<pre>';
        print_r($request);
    }
}
