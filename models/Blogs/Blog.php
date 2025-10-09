<?php

namespace Merudairy\Newsite\models\Blogs;

use sigawa\mvccore\db\DbModel;

class Blog extends DbModel
{
    public static function tableName(): string { return strtolower('Blog'); }
    public function attributes(): array { return []; }
    public function labels(): array { return []; }
    public function rules() { return []; }
}