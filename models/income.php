<?php
class Income extends Finances {
    public function __construct(
        $amount,
        $desc,
        $date,
        $category_id,
        $user_id
    ) {
        parent::__construct(
            "incomes",
            $amount,
            $desc,
            $date,
            $category_id,
            $user_id
        );
    }
}
