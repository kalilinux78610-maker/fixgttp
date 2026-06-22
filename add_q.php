<?php
$q = new App\Models\McqQuestion();
$q->submodule_id = 17;
$q->question_text = 'What is HTML?';
$q->points = 10;
$q->save();

$o1 = new App\Models\McqOption();
$o1->question_id = $q->id;
$o1->option_text = 'HyperText Markup Language';
$o1->is_correct = true;
$o1->save();

$o2 = new App\Models\McqOption();
$o2->question_id = $q->id;
$o2->option_text = 'Programming Language';
$o2->is_correct = false;
$o2->save();
echo "Done";
