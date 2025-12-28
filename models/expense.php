<?php
class Expense extends Finances {
    public function __construct(
        $amount,
        $desc,
        $date,
        $category_id,
        $user_id
    ) {
        parent::__construct(
            "expenses",
            $amount,
            $desc,
            $date,
            $category_id,
            $user_id
        );
    }
}
