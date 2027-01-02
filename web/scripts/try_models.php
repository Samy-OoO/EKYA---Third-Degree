<?php
require __DIR__ . '/../app/bootstrap.php';
$id = Incident::create(['category' => 'request', 'needs' => 'food', 'urgency' => 'low', 'place_id' => null, 'people_count' => 5, 'summary' => 'test']);
Incident::addHistory($id, null, 'new', null, 'test');
print_r(Incident::find($id));
print_r(Incident::history($id));