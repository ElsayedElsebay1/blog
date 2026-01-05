<?php
$validates=[
    "name"=>[
        'filter'   => FILTER_VALIDATE_REGEXP,
        'error'     => "username invalid",
        'myoptions' =>[  'options'=>['regexp'=>'/^[A-Za-z]{3,20}$/'] 
        ]
    ],

    "password"=>[
             'filter'   => FILTER_VALIDATE_REGEXP,
             'error'    => "password invalid",
             'myoptions'=>[
                  'options'  =>['regexp'=>'/^[A-Za-z0-9]{6,}$/']
             ]
     ],


   "email"=>[
       'filter'=> FILTER_VALIDATE_EMAIL,
        'error'=> "email invalid"
      
    ],


 "phone"=>[
        'filter'    => FILTER_VALIDATE_INT,
        'error'     => "phone invalid",
    
        ]
 
];