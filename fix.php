<?php
require "vendor/autoload.php";
require "bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();
App\Models\Club::all()->each(function($club) {
    App\Models\ClubMember::firstOrCreate(
        ["club_id" => $club->id, "user_id" => $club->user_id],
        ["role" => "owner", "status" => "approved"]
    );
});
echo "Done\n";
