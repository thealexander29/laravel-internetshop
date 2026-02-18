<?php

Schedule::call(new \App\Http\Controllers\Console\Mail\SendController())->everyMinute();
