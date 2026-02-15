<?php

namespace Meum\App;

use Meum\Request\AbstractRequest;

class Application
{
    public function run(?AbstractRequest $request = null): void
    {
        echo '<pre>';
        print_r($request);
    }
}
