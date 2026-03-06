<?php
/**
 * index.php
 * 
 * This file contains data arrays for various print products and their options.
 */

$dataBookmarks = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 1039,
                "name" => "297 x 420 mm (DIN A3 portrait)",
                "order_connect_value" => "297 x 420 mm (DIN A3 portrait)",
                "data" => [
                    "width" => 297,
                    "height" => 420
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1045,
                "name" => "74 x 105 mm (DIN A7 portrait)",
                "order_connect_value" => "74 x 105 mm (DIN A7 portrait)",
                "data" => [
                    "width" => 74,
                    "height" => 105
                ]
            ],
            [
                "id" => 1042,
                "name" => "52 x 74 mm (DIN A8 portrait)",
                "order_connect_value" => "52 x 74 mm (DIN A8 portrait)",
                "data" => [
                    "width" => 52,
                    "height" => 74
                ]
            ],
            [
                "id" => 1040,
                "name" => "420 x 297 mm (DIN A3 landscape)",
                "order_connect_value" => "420 x 297 mm (DIN A3 landscape)",
                "data" => [
                    "width" => 420,
                    "height" => 297
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1049,
                "name" => "105 x 74 mm (DIN A7 landscape)",
                "order_connect_value" => "105 x 74 mm (DIN A7 landscape)",
                "data" => [
                    "width" => 105,
                    "height" => 74
                ]
            ],
            [
                "id" => 1044,
                "name" => "74 x 52 mm (DIN A8 landscape)",
                "order_connect_value" => "74 x 52 mm (DIN A8 landscape)",
                "data" => [
                    "width" => 74,
                    "height" => 52
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 1048,
                "name" => "98 x 98 mm (S98)",
                "order_connect_value" => "98 x 98 mm (S98)",
                "data" => [
                    "width" => 98,
                    "height" => 98
                ]
            ],
            [
                "id" => 1041,
                "name" => "50 x 90 mm (50 x 90 portrait)",
                "order_connect_value" => "50 x 90 mm (50 x 90 portrait)",
                "data" => [
                    "width" => 50,
                    "height" => 90
                ]
            ],
            [
                "id" => 1043,
                "name" => "55 x 85 mm (55 x 85 portrait)",
                "order_connect_value" => "55 x 85 mm (55 x 85 portrait)",
                "data" => [
                    "width" => 55,
                    "height" => 85
                ]
            ],
            [
                "id" => 1046,
                "name" => "85 x 55 mm (55 x 85 landscape)",
                "order_connect_value" => "85 x 55 mm (55 x 85 landscape)",
                "data" => [
                    "width" => 85,
                    "height" => 55
                ]
            ],
            [
                "id" => 1047,
                "name" => "90 x 50 mm (50 x 90 landscape)",
                "order_connect_value" => "90 x 50 mm (50 x 90 landscape)",
                "data" => [
                    "width" => 90,
                    "height" => 50
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            [
                "id" => 1023,
                "name" => "2",
                "order_connect_value" => 2
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 849,
                "name" => "4/1c",
                "order_connect_value" => "4/1c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1086,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ],
            [
                "id" => 1098,
                "name" => "240 g/m² Multicard 1S",
                "order_connect_value" => "240 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 240,
                    "thickness" => 365
                ]
            ],
            [
                "id" => 1099,
                "name" => "250 g/m² Multicard 1S",
                "order_connect_value" => "250 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 1100,
                "name" => "300 g/m² Multicard 1S",
                "order_connect_value" => "300 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 360
                ]
            ],
            [
                "id" => 1101,
                "name" => "350 g/m² Multicard 1S",
                "order_connect_value" => "350 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 425
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1117,
                "name" => "400 g/m² coated gloss",
                "order_connect_value" => "400 g/m² coated gloss",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1118,
                "name" => "400 g/m² coated matt",
                "order_connect_value" => "400 g/m² coated matt",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 408
                ]
            ]
        ]
    ],
    [
        "id" => 40,
        "name" => "Laminating",
        "required" => false,
        "values" => [
            [
                "id" => 1031,
                "name" => "1-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1032,
                "name" => "1-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1033,
                "name" => "1-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1034,
                "name" => "1-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1035,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1036,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1037,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1038,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 47,
        "name" => "Drilling holes",
        "required" => false,
        "values" => [
            [
                "id" => 1080,
                "name" => "2 drilling holes - 6 mm",
                "order_connect_value" => "2 drilling holes - 6 mm"
            ],
            [
                "id" => 1081,
                "name" => "4 drilling holes - 6 mm",
                "order_connect_value" => "4 drilling holes - 6 mm"
            ],
            [
                "id" => 1111,
                "name" => "1 drilling hole - 3 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1112,
                "name" => "1 drilling hole - 3 mm (top middle - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top middle - 10 mm edge)"
            ],
            [
                "id" => 1113,
                "name" => "1 drilling hole - 3 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top right - 10 mm edge)"
            ],
            [
                "id" => 1114,
                "name" => "1 drilling hole - 5 mm (top centre - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top centre - 10 mm edge)"
            ],
            [
                "id" => 1115,
                "name" => "1 drilling hole - 5 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1116,
                "name" => "1 drilling hole - 5 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top right - 10 mm edge)"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1107,
                "name" => "4 rounded corners 3.5 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 3.5 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ]
        ]
    ]
];

$dataBookSoftcoverGlued = [
    [
        "id" => 35,
        "name" => "Perfect binding",
        "required" => true,
        "values" => [
            [
                "id" => 1027,
                "name" => "Perfect binding, binding left",
                "order_connect_value" => "Perfect binding, binding left"
            ]
        ]
    ],
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 1105,
                "name" => "Digital-Budget",
                "order_connect_value" => "Digital-Budget"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ],
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ],
            [
                "id" => 1133,
                "name" => "115 x 180 mm (Roman 1)",
                "order_connect_value" => "115 x 180 mm (Roman 1)",
                "data" => [
                    "width" => 115,
                    "height" => 180
                ]
            ],
            [
                "id" => 1134,
                "name" => "125 x 190 mm (Roman 2)",
                "order_connect_value" => "125 x 190 mm (Roman 2)",
                "data" => [
                    "width" => 125,
                    "height" => 190
                ]
            ],
            [
                "id" => 1135,
                "name" => "125 x 200 mm (Roman 3)",
                "order_connect_value" => "125 x 200 mm (Roman 3)",
                "data" => [
                    "width" => 125,
                    "height" => 200
                ]
            ],
            [
                "id" => 1136,
                "name" => "135 x 215 mm (Roman 4)",
                "order_connect_value" => "135 x 215 mm (Roman 4)",
                "data" => [
                    "width" => 135,
                    "height" => 215
                ]
            ],
            [
                "id" => 1137,
                "name" => "140 x 215 mm (Roman 5)",
                "order_connect_value" => "140 x 215 mm (Roman 5)",
                "data" => [
                    "width" => 140,
                    "height" => 215
                ]
            ]
        ]
    ],
    [
        "id" => 30,
        "name" => "Page number of cover",
        "required" => true,
        "values" => [
            [
                "id" => 776,
                "name" => "4",
                "order_connect_value" => 4
            ]
        ]
    ],
    [
        "id" => 26,
        "name" => "Color of Cover",
        "required" => true,
        "values" => [
            [
                "id" => 855,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 772,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 24,
        "name" => "Paper of cover",
        "required" => true,
        "values" => [
            [
                "id" => 857,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 865,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 775,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 860,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 864,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 856,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 866,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 773,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 861,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 867,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 1090,
                "name" => "240 g/m² Multicard 1S",
                "order_connect_value" => "240 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 240,
                    "thickness" => 365
                ]
            ],
            [
                "id" => 1091,
                "name" => "250 g/m² Multicard 1S",
                "order_connect_value" => "250 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 1092,
                "name" => "300 g/m² Multicard 1S",
                "order_connect_value" => "300 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 360
                ]
            ],
            [
                "id" => 1093,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1095,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 896,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 897,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 892,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 893,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ]
        ]
    ],
    [
        "id" => 43,
        "name" => "Laminating of Cover",
        "required" => false,
        "values" => [
            [
                "id" => 1060,
                "name" => "1-sided anti-scratch matt lamination",
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1061,
                "name" => "1-sided gloss lamination",
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1062,
                "name" => "1-sided matt lamination",
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1063,
                "name" => "1-sided softtouch matt lamination",
                "order_connect_value" => "1-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72],
            ["id" => 807, "name" => "74", "order_connect_value" => 74],
            ["id" => 808, "name" => "76", "order_connect_value" => 76],
            ["id" => 809, "name" => "78", "order_connect_value" => 78],
            ["id" => 810, "name" => "80", "order_connect_value" => 80],
            ["id" => 811, "name" => "82", "order_connect_value" => 82],
            ["id" => 812, "name" => "84", "order_connect_value" => 84],
            ["id" => 813, "name" => "86", "order_connect_value" => 86],
            ["id" => 814, "name" => "88", "order_connect_value" => 88],
            ["id" => 815, "name" => "90", "order_connect_value" => 90],
            ["id" => 816, "name" => "92", "order_connect_value" => 92],
            ["id" => 817, "name" => "94", "order_connect_value" => 94],
            ["id" => 818, "name" => "96", "order_connect_value" => 96],
            ["id" => 819, "name" => "98", "order_connect_value" => 98],
            ["id" => 820, "name" => "100", "order_connect_value" => 100],
            ["id" => 821, "name" => "102", "order_connect_value" => 102],
            ["id" => 822, "name" => "104", "order_connect_value" => 104],
            ["id" => 823, "name" => "106", "order_connect_value" => 106],
            ["id" => 824, "name" => "108", "order_connect_value" => 108],
            ["id" => 825, "name" => "110", "order_connect_value" => 110],
            ["id" => 826, "name" => "112", "order_connect_value" => 112],
            ["id" => 827, "name" => "114", "order_connect_value" => 114],
            ["id" => 828, "name" => "116", "order_connect_value" => 116],
            ["id" => 829, "name" => "118", "order_connect_value" => 118],
            ["id" => 830, "name" => "120", "order_connect_value" => 120],
            ["id" => 831, "name" => "122", "order_connect_value" => 122],
            ["id" => 832, "name" => "124", "order_connect_value" => 124],
            ["id" => 833, "name" => "126", "order_connect_value" => 126],
            ["id" => 834, "name" => "128", "order_connect_value" => 128],
            ["id" => 835, "name" => "130", "order_connect_value" => 130],
            ["id" => 836, "name" => "132", "order_connect_value" => 132],
            ["id" => 837, "name" => "134", "order_connect_value" => 134],
            ["id" => 838, "name" => "136", "order_connect_value" => 136],
            ["id" => 839, "name" => "138", "order_connect_value" => 138],
            ["id" => 840, "name" => "140", "order_connect_value" => 140],
            ["id" => 841, "name" => "142", "order_connect_value" => 142],
            ["id" => 842, "name" => "144", "order_connect_value" => 144],
            ["id" => 843, "name" => "146", "order_connect_value" => 146],
            ["id" => 844, "name" => "148", "order_connect_value" => 148],
            ["id" => 845, "name" => "150", "order_connect_value" => 150],
            ["id" => 880, "name" => "152", "order_connect_value" => 152],
            ["id" => 899, "name" => "154", "order_connect_value" => 154],
            ["id" => 900, "name" => "156", "order_connect_value" => 156],
            ["id" => 901, "name" => "158", "order_connect_value" => 158],
            ["id" => 902, "name" => "160", "order_connect_value" => 160],
            ["id" => 903, "name" => "162", "order_connect_value" => 162],
            ["id" => 904, "name" => "164", "order_connect_value" => 164],
            ["id" => 905, "name" => "166", "order_connect_value" => 166],
            ["id" => 906, "name" => "168", "order_connect_value" => 168],
            ["id" => 907, "name" => "170", "order_connect_value" => 170],
            ["id" => 908, "name" => "172", "order_connect_value" => 172],
            ["id" => 909, "name" => "174", "order_connect_value" => 174],
            ["id" => 910, "name" => "176", "order_connect_value" => 176],
            ["id" => 911, "name" => "178", "order_connect_value" => 178],
            ["id" => 912, "name" => "180", "order_connect_value" => 180],
            ["id" => 913, "name" => "182", "order_connect_value" => 182],
            ["id" => 914, "name" => "184", "order_connect_value" => 184],
            ["id" => 915, "name" => "186", "order_connect_value" => 186],
            ["id" => 916, "name" => "188", "order_connect_value" => 188],
            ["id" => 917, "name" => "190", "order_connect_value" => 190],
            ["id" => 918, "name" => "192", "order_connect_value" => 192],
            ["id" => 919, "name" => "194", "order_connect_value" => 194],
            ["id" => 920, "name" => "196", "order_connect_value" => 196],
            ["id" => 921, "name" => "198", "order_connect_value" => 198],
            ["id" => 922, "name" => "200", "order_connect_value" => 200],
            ["id" => 923, "name" => "202", "order_connect_value" => 202],
            ["id" => 924, "name" => "204", "order_connect_value" => 204],
            ["id" => 925, "name" => "206", "order_connect_value" => 206],
            ["id" => 926, "name" => "208", "order_connect_value" => 208],
            ["id" => 927, "name" => "210", "order_connect_value" => 210],
            ["id" => 928, "name" => "212", "order_connect_value" => 212],
            ["id" => 929, "name" => "214", "order_connect_value" => 214],
            ["id" => 930, "name" => "216", "order_connect_value" => 216],
            ["id" => 931, "name" => "218", "order_connect_value" => 218],
            ["id" => 932, "name" => "220", "order_connect_value" => 220],
            ["id" => 933, "name" => "222", "order_connect_value" => 222],
            ["id" => 934, "name" => "224", "order_connect_value" => 224],
            ["id" => 935, "name" => "226", "order_connect_value" => 226],
            ["id" => 936, "name" => "228", "order_connect_value" => 228],
            ["id" => 937, "name" => "230", "order_connect_value" => 230],
            ["id" => 938, "name" => "232", "order_connect_value" => 232],
            ["id" => 939, "name" => "234", "order_connect_value" => 234],
            ["id" => 940, "name" => "236", "order_connect_value" => 236],
            ["id" => 941, "name" => "238", "order_connect_value" => 238],
            ["id" => 942, "name" => "240", "order_connect_value" => 240],
            ["id" => 943, "name" => "242", "order_connect_value" => 242],
            ["id" => 944, "name" => "244", "order_connect_value" => 244],
            ["id" => 945, "name" => "246", "order_connect_value" => 246],
            ["id" => 946, "name" => "248", "order_connect_value" => 248],
            ["id" => 947, "name" => "250", "order_connect_value" => 250],
            ["id" => 948, "name" => "252", "order_connect_value" => 252],
            ["id" => 949, "name" => "254", "order_connect_value" => 254],
            ["id" => 950, "name" => "256", "order_connect_value" => 256],
            ["id" => 951, "name" => "258", "order_connect_value" => 258],
            ["id" => 952, "name" => "260", "order_connect_value" => 260],
            ["id" => 953, "name" => "262", "order_connect_value" => 262],
            ["id" => 954, "name" => "264", "order_connect_value" => 264],
            ["id" => 955, "name" => "266", "order_connect_value" => 266],
            ["id" => 956, "name" => "268", "order_connect_value" => 268],
            ["id" => 957, "name" => "270", "order_connect_value" => 270],
            ["id" => 958, "name" => "272", "order_connect_value" => 272],
            ["id" => 959, "name" => "274", "order_connect_value" => 274],
            ["id" => 960, "name" => "276", "order_connect_value" => 276],
            ["id" => 961, "name" => "278", "order_connect_value" => 278],
            ["id" => 962, "name" => "280", "order_connect_value" => 280],
            ["id" => 963, "name" => "282", "order_connect_value" => 282],
            ["id" => 964, "name" => "284", "order_connect_value" => 284],
            ["id" => 965, "name" => "286", "order_connect_value" => 286],
            ["id" => 966, "name" => "288", "order_connect_value" => 288],
            ["id" => 967, "name" => "290", "order_connect_value" => 290],
            ["id" => 968, "name" => "292", "order_connect_value" => 292],
            ["id" => 969, "name" => "294", "order_connect_value" => 294],
            ["id" => 970, "name" => "296", "order_connect_value" => 296],
            ["id" => 971, "name" => "298", "order_connect_value" => 298],
            ["id" => 972, "name" => "300", "order_connect_value" => 300],
            ["id" => 973, "name" => "302", "order_connect_value" => 302],
            ["id" => 974, "name" => "304", "order_connect_value" => 304],
            ["id" => 975, "name" => "306", "order_connect_value" => 306],
            ["id" => 976, "name" => "308", "order_connect_value" => 308],
            ["id" => 977, "name" => "310", "order_connect_value" => 310],
            ["id" => 978, "name" => "312", "order_connect_value" => 312],
            ["id" => 979, "name" => "314", "order_connect_value" => 314],
            ["id" => 980, "name" => "316", "order_connect_value" => 316],
            ["id" => 981, "name" => "318", "order_connect_value" => 318],
            ["id" => 982, "name" => "320", "order_connect_value" => 320],
            ["id" => 983, "name" => "322", "order_connect_value" => 322],
            ["id" => 984, "name" => "324", "order_connect_value" => 324],
            ["id" => 985, "name" => "326", "order_connect_value" => 326],
            ["id" => 986, "name" => "328", "order_connect_value" => 328],
            ["id" => 987, "name" => "330", "order_connect_value" => 330],
            ["id" => 988, "name" => "332", "order_connect_value" => 332],
            ["id" => 989, "name" => "334", "order_connect_value" => 334],
            ["id" => 990, "name" => "336", "order_connect_value" => 336],
            ["id" => 991, "name" => "338", "order_connect_value" => 338],
            ["id" => 992, "name" => "340", "order_connect_value" => 340],
            ["id" => 993, "name" => "342", "order_connect_value" => 342],
            ["id" => 994, "name" => "344", "order_connect_value" => 344],
            ["id" => 995, "name" => "346", "order_connect_value" => 346],
            ["id" => 996, "name" => "348", "order_connect_value" => 348],
            ["id" => 997, "name" => "350", "order_connect_value" => 350],
            ["id" => 998, "name" => "352", "order_connect_value" => 352],
            ["id" => 999, "name" => "354", "order_connect_value" => 354],
            ["id" => 1000, "name" => "356", "order_connect_value" => 356],
            ["id" => 1001, "name" => "358", "order_connect_value" => 358],
            ["id" => 1002, "name" => "360", "order_connect_value" => 360],
            ["id" => 1003, "name" => "362", "order_connect_value" => 362],
            ["id" => 1004, "name" => "364", "order_connect_value" => 364],
            ["id" => 1005, "name" => "366", "order_connect_value" => 366],
            ["id" => 1006, "name" => "368", "order_connect_value" => 368],
            ["id" => 1007, "name" => "370", "order_connect_value" => 370],
            ["id" => 1008, "name" => "372", "order_connect_value" => 372],
            ["id" => 1009, "name" => "374", "order_connect_value" => 374],
            ["id" => 1010, "name" => "376", "order_connect_value" => 376],
            ["id" => 1011, "name" => "378", "order_connect_value" => 378],
            ["id" => 1012, "name" => "380", "order_connect_value" => 380],
            ["id" => 1013, "name" => "382", "order_connect_value" => 382],
            ["id" => 1014, "name" => "384", "order_connect_value" => 384],
            ["id" => 1015, "name" => "386", "order_connect_value" => 386],
            ["id" => 1016, "name" => "388", "order_connect_value" => 388],
            ["id" => 1017, "name" => "390", "order_connect_value" => 390],
            ["id" => 1018, "name" => "392", "order_connect_value" => 392],
            ["id" => 1019, "name" => "394", "order_connect_value" => 394],
            ["id" => 1020, "name" => "396", "order_connect_value" => 396],
            ["id" => 1021, "name" => "398", "order_connect_value" => 398],
            ["id" => 1022, "name" => "400", "order_connect_value" => 400]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 1130,
                "name" => "80 g/m² Roman 1.95",
                "additional_production_days" => 1,
                "order_connect_value" => "80 g/m² Roman 1.95",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 156
                ]
            ],
            [
                "id" => 1131,
                "name" => "90 g/m² Roman 1.95",
                "additional_production_days" => 1,
                "order_connect_value" => "90 g/m² Roman 1.95",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 176
                ]
            ],
            [
                "id" => 1132,
                "name" => "120 g/m² Roman 1.95",
                "additional_production_days" => 1,
                "order_connect_value" => "120 g/m² Roman 1.95",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 234
                ]
            ]
        ]
    ]
];

$dataCardSet = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 1041,
                "name" => "50 x 90 mm (50 x 90 portrait)",
                "order_connect_value" => "50 x 90 mm (50 x 90 portrait)",
                "data" => [
                    "width" => 50,
                    "height" => 90
                ]
            ],
            [
                "id" => 1042,
                "name" => "52 x 74 mm (DIN A8 portrait)",
                "order_connect_value" => "52 x 74 mm (DIN A8 portrait)",
                "data" => [
                    "width" => 52,
                    "height" => 74
                ]
            ],
            [
                "id" => 1043,
                "name" => "55 x 85 mm (55 x 85 portrait)",
                "order_connect_value" => "55 x 85 mm (55 x 85 portrait)",
                "data" => [
                    "width" => 55,
                    "height" => 85
                ]
            ],
            [
                "id" => 1044,
                "name" => "74 x 52 mm (DIN A8 landscape)",
                "order_connect_value" => "74 x 52 mm (DIN A8 landscape)",
                "data" => [
                    "width" => 74,
                    "height" => 52
                ]
            ],
            [
                "id" => 1045,
                "name" => "74 x 105 mm (DIN A7 portrait)",
                "order_connect_value" => "74 x 105 mm (DIN A7 portrait)",
                "data" => [
                    "width" => 74,
                    "height" => 105
                ]
            ],
            [
                "id" => 1046,
                "name" => "85 x 55 mm (55 x 85 landscape)",
                "order_connect_value" => "85 x 55 mm (55 x 85 landscape)",
                "data" => [
                    "width" => 85,
                    "height" => 55
                ]
            ],
            [
                "id" => 1047,
                "name" => "90 x 50 mm (50 x 90 landscape)",
                "order_connect_value" => "90 x 50 mm (50 x 90 landscape)",
                "data" => [
                    "width" => 90,
                    "height" => 50
                ]
            ],
            [
                "id" => 1048,
                "name" => "98 x 98 mm (S98)",
                "order_connect_value" => "98 x 98 mm (S98)",
                "data" => [
                    "width" => 98,
                    "height" => 98
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1049,
                "name" => "105 x 74 mm (DIN A7 landscape)",
                "order_connect_value" => "105 x 74 mm (DIN A7 landscape)",
                "data" => [
                    "width" => 105,
                    "height" => 74
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 1039,
                "name" => "297 x 420 mm (DIN A3 portrait)",
                "order_connect_value" => "297 x 420 mm (DIN A3 portrait)",
                "data" => [
                    "width" => 297,
                    "height" => 420
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ],
            [
                "id" => 1040,
                "name" => "420 x 297 mm (DIN A3 landscape)",
                "order_connect_value" => "420 x 297 mm (DIN A3 landscape)",
                "data" => [
                    "width" => 420,
                    "height" => 297
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 1024, "name" => "4", "order_connect_value" => 4],
            ["id" => 1025, "name" => "6", "order_connect_value" => 6],
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 787, "name" => "10", "order_connect_value" => 10],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 788, "name" => "14", "order_connect_value" => 14],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 789, "name" => "18", "order_connect_value" => 18],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72],
            ["id" => 807, "name" => "74", "order_connect_value" => 74],
            ["id" => 808, "name" => "76", "order_connect_value" => 76],
            ["id" => 809, "name" => "78", "order_connect_value" => 78],
            ["id" => 810, "name" => "80", "order_connect_value" => 80],
            ["id" => 811, "name" => "82", "order_connect_value" => 82],
            ["id" => 812, "name" => "84", "order_connect_value" => 84],
            ["id" => 813, "name" => "86", "order_connect_value" => 86],
            ["id" => 814, "name" => "88", "order_connect_value" => 88],
            ["id" => 815, "name" => "90", "order_connect_value" => 90],
            ["id" => 816, "name" => "92", "order_connect_value" => 92],
            ["id" => 817, "name" => "94", "order_connect_value" => 94],
            ["id" => 818, "name" => "96", "order_connect_value" => 96],
            ["id" => 819, "name" => "98", "order_connect_value" => 98],
            ["id" => 820, "name" => "100", "order_connect_value" => 100],
            ["id" => 821, "name" => "102", "order_connect_value" => 102],
            ["id" => 822, "name" => "104", "order_connect_value" => 104],
            ["id" => 823, "name" => "106", "order_connect_value" => 106],
            ["id" => 824, "name" => "108", "order_connect_value" => 108],
            ["id" => 825, "name" => "110", "order_connect_value" => 110],
            ["id" => 826, "name" => "112", "order_connect_value" => 112],
            ["id" => 827, "name" => "114", "order_connect_value" => 114],
            ["id" => 828, "name" => "116", "order_connect_value" => 116],
            ["id" => 829, "name" => "118", "order_connect_value" => 118],
            ["id" => 830, "name" => "120", "order_connect_value" => 120],
            ["id" => 831, "name" => "122", "order_connect_value" => 122],
            ["id" => 832, "name" => "124", "order_connect_value" => 124],
            ["id" => 833, "name" => "126", "order_connect_value" => 126],
            ["id" => 834, "name" => "128", "order_connect_value" => 128],
            ["id" => 835, "name" => "130", "order_connect_value" => 130],
            ["id" => 836, "name" => "132", "order_connect_value" => 132],
            ["id" => 837, "name" => "134", "order_connect_value" => 134],
            ["id" => 838, "name" => "136", "order_connect_value" => 136],
            ["id" => 839, "name" => "138", "order_connect_value" => 138],
            ["id" => 840, "name" => "140", "order_connect_value" => 140],
            ["id" => 841, "name" => "142", "order_connect_value" => 142],
            ["id" => 842, "name" => "144", "order_connect_value" => 144],
            ["id" => 843, "name" => "146", "order_connect_value" => 146],
            ["id" => 844, "name" => "148", "order_connect_value" => 148],
            ["id" => 845, "name" => "150", "order_connect_value" => 150],
            ["id" => 880, "name" => "152", "order_connect_value" => 152],
            ["id" => 899, "name" => "154", "order_connect_value" => 154],
            ["id" => 900, "name" => "156", "order_connect_value" => 156],
            ["id" => 901, "name" => "158", "order_connect_value" => 158],
            ["id" => 902, "name" => "160", "order_connect_value" => 160],
            ["id" => 903, "name" => "162", "order_connect_value" => 162],
            ["id" => 904, "name" => "164", "order_connect_value" => 164],
            ["id" => 905, "name" => "166", "order_connect_value" => 166],
            ["id" => 906, "name" => "168", "order_connect_value" => 168],
            ["id" => 907, "name" => "170", "order_connect_value" => 170],
            ["id" => 908, "name" => "172", "order_connect_value" => 172],
            ["id" => 909, "name" => "174", "order_connect_value" => 174],
            ["id" => 910, "name" => "176", "order_connect_value" => 176],
            ["id" => 911, "name" => "178", "order_connect_value" => 178],
            ["id" => 912, "name" => "180", "order_connect_value" => 180],
            ["id" => 913, "name" => "182", "order_connect_value" => 182],
            ["id" => 914, "name" => "184", "order_connect_value" => 184],
            ["id" => 915, "name" => "186", "order_connect_value" => 186],
            ["id" => 916, "name" => "188", "order_connect_value" => 188],
            ["id" => 917, "name" => "190", "order_connect_value" => 190],
            ["id" => 918, "name" => "192", "order_connect_value" => 192],
            ["id" => 919, "name" => "194", "order_connect_value" => 194],
            ["id" => 920, "name" => "196", "order_connect_value" => 196],
            ["id" => 921, "name" => "198", "order_connect_value" => 198],
            ["id" => 922, "name" => "200", "order_connect_value" => 200],
            ["id" => 923, "name" => "202", "order_connect_value" => 202],
            ["id" => 924, "name" => "204", "order_connect_value" => 204],
            ["id" => 925, "name" => "206", "order_connect_value" => 206],
            ["id" => 926, "name" => "208", "order_connect_value" => 208],
            ["id" => 927, "name" => "210", "order_connect_value" => 210],
            ["id" => 928, "name" => "212", "order_connect_value" => 212],
            ["id" => 929, "name" => "214", "order_connect_value" => 214],
            ["id" => 930, "name" => "216", "order_connect_value" => 216],
            ["id" => 931, "name" => "218", "order_connect_value" => 218],
            ["id" => 932, "name" => "220", "order_connect_value" => 220],
            ["id" => 933, "name" => "222", "order_connect_value" => 222],
            ["id" => 934, "name" => "224", "order_connect_value" => 224],
            ["id" => 935, "name" => "226", "order_connect_value" => 226],
            ["id" => 936, "name" => "228", "order_connect_value" => 228],
            ["id" => 937, "name" => "230", "order_connect_value" => 230],
            ["id" => 938, "name" => "232", "order_connect_value" => 232],
            ["id" => 939, "name" => "234", "order_connect_value" => 234],
            ["id" => 940, "name" => "236", "order_connect_value" => 236],
            ["id" => 941, "name" => "238", "order_connect_value" => 238],
            ["id" => 942, "name" => "240", "order_connect_value" => 240],
            ["id" => 943, "name" => "242", "order_connect_value" => 242],
            ["id" => 944, "name" => "244", "order_connect_value" => 244],
            ["id" => 945, "name" => "246", "order_connect_value" => 246],
            ["id" => 946, "name" => "248", "order_connect_value" => 248],
            ["id" => 947, "name" => "250", "order_connect_value" => 250],
            ["id" => 948, "name" => "252", "order_connect_value" => 252],
            ["id" => 949, "name" => "254", "order_connect_value" => 254],
            ["id" => 950, "name" => "256", "order_connect_value" => 256],
            ["id" => 951, "name" => "258", "order_connect_value" => 258],
            ["id" => 952, "name" => "260", "order_connect_value" => 260],
            ["id" => 953, "name" => "262", "order_connect_value" => 262],
            ["id" => 954, "name" => "264", "order_connect_value" => 264],
            ["id" => 955, "name" => "266", "order_connect_value" => 266],
            ["id" => 956, "name" => "268", "order_connect_value" => 268],
            ["id" => 957, "name" => "270", "order_connect_value" => 270],
            ["id" => 958, "name" => "272", "order_connect_value" => 272],
            ["id" => 959, "name" => "274", "order_connect_value" => 274],
            ["id" => 960, "name" => "276", "order_connect_value" => 276],
            ["id" => 961, "name" => "278", "order_connect_value" => 278],
            ["id" => 962, "name" => "280", "order_connect_value" => 280],
            ["id" => 963, "name" => "282", "order_connect_value" => 282],
            ["id" => 964, "name" => "284", "order_connect_value" => 284],
            ["id" => 965, "name" => "286", "order_connect_value" => 286],
            ["id" => 966, "name" => "288", "order_connect_value" => 288],
            ["id" => 967, "name" => "290", "order_connect_value" => 290],
            ["id" => 968, "name" => "292", "order_connect_value" => 292],
            ["id" => 969, "name" => "294", "order_connect_value" => 294],
            ["id" => 970, "name" => "296", "order_connect_value" => 296],
            ["id" => 971, "name" => "298", "order_connect_value" => 298],
            ["id" => 972, "name" => "300", "order_connect_value" => 300],
            ["id" => 973, "name" => "302", "order_connect_value" => 302],
            ["id" => 974, "name" => "304", "order_connect_value" => 304],
            ["id" => 975, "name" => "306", "order_connect_value" => 306],
            ["id" => 976, "name" => "308", "order_connect_value" => 308],
            ["id" => 977, "name" => "310", "order_connect_value" => 310],
            ["id" => 978, "name" => "312", "order_connect_value" => 312],
            ["id" => 979, "name" => "314", "order_connect_value" => 314],
            ["id" => 980, "name" => "316", "order_connect_value" => 316],
            ["id" => 981, "name" => "318", "order_connect_value" => 318],
            ["id" => 982, "name" => "320", "order_connect_value" => 320],
            ["id" => 983, "name" => "322", "order_connect_value" => 322],
            ["id" => 984, "name" => "324", "order_connect_value" => 324],
            ["id" => 985, "name" => "326", "order_connect_value" => 326],
            ["id" => 986, "name" => "328", "order_connect_value" => 328],
            ["id" => 987, "name" => "330", "order_connect_value" => 330],
            ["id" => 988, "name" => "332", "order_connect_value" => 332],
            ["id" => 989, "name" => "334", "order_connect_value" => 334],
            ["id" => 990, "name" => "336", "order_connect_value" => 336],
            ["id" => 991, "name" => "338", "order_connect_value" => 338],
            ["id" => 992, "name" => "340", "order_connect_value" => 340],
            ["id" => 993, "name" => "342", "order_connect_value" => 342],
            ["id" => 994, "name" => "344", "order_connect_value" => 344],
            ["id" => 995, "name" => "346", "order_connect_value" => 346],
            ["id" => 996, "name" => "348", "order_connect_value" => 348],
            ["id" => 997, "name" => "350", "order_connect_value" => 350],
            ["id" => 998, "name" => "352", "order_connect_value" => 352],
            ["id" => 999, "name" => "354", "order_connect_value" => 354],
            ["id" => 1000, "name" => "356", "order_connect_value" => 356],
            ["id" => 1001, "name" => "358", "order_connect_value" => 358],
            ["id" => 1002, "name" => "360", "order_connect_value" => 360],
            ["id" => 1003, "name" => "362", "order_connect_value" => 362],
            ["id" => 1004, "name" => "364", "order_connect_value" => 364],
            ["id" => 1005, "name" => "366", "order_connect_value" => 366],
            ["id" => 1006, "name" => "368", "order_connect_value" => 368],
            ["id" => 1007, "name" => "370", "order_connect_value" => 370],
            ["id" => 1008, "name" => "372", "order_connect_value" => 372],
            ["id" => 1009, "name" => "374", "order_connect_value" => 374],
            ["id" => 1010, "name" => "376", "order_connect_value" => 376],
            ["id" => 1011, "name" => "378", "order_connect_value" => 378],
            ["id" => 1012, "name" => "380", "order_connect_value" => 380],
            ["id" => 1013, "name" => "382", "order_connect_value" => 382],
            ["id" => 1014, "name" => "384", "order_connect_value" => 384],
            ["id" => 1015, "name" => "386", "order_connect_value" => 386],
            ["id" => 1016, "name" => "388", "order_connect_value" => 388],
            ["id" => 1017, "name" => "390", "order_connect_value" => 390],
            ["id" => 1018, "name" => "392", "order_connect_value" => 392],
            ["id" => 1019, "name" => "394", "order_connect_value" => 394],
            ["id" => 1020, "name" => "396", "order_connect_value" => 396],
            ["id" => 1021, "name" => "398", "order_connect_value" => 398],
            ["id" => 1022, "name" => "400", "order_connect_value" => 400]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 849,
                "name" => "4/1c",
                "order_connect_value" => "4/1c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1117,
                "name" => "400 g/m² coated gloss",
                "order_connect_value" => "400 g/m² coated gloss",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1118,
                "name" => "400 g/m² coated matt",
                "order_connect_value" => "400 g/m² coated matt",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 408
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1099,
                "name" => "250 g/m² Multicard 1S",
                "order_connect_value" => "250 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 1100,
                "name" => "300 g/m² Multicard 1S",
                "order_connect_value" => "300 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 360
                ]
            ],
            [
                "id" => 1101,
                "name" => "350 g/m² Multicard 1S",
                "order_connect_value" => "350 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 425
                ]
            ]
        ]
    ],
    [
        "id" => 44,
        "name" => "Laminating of Content",
        "required" => false,
        "values" => [
            [
                "id" => 1068,
                "name" => "1-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1069,
                "name" => "1-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1070,
                "name" => "1-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1071,
                "name" => "1-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1072,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1073,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1074,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1075,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 47,
        "name" => "Drilling holes",
        "required" => false,
        "values" => [
            [
                "id" => 1080,
                "name" => "2 drilling holes - 6 mm",
                "order_connect_value" => "2 drilling holes - 6 mm"
            ],
            [
                "id" => 1081,
                "name" => "4 drilling holes - 6 mm",
                "order_connect_value" => "4 drilling holes - 6 mm"
            ],
            [
                "id" => 1111,
                "name" => "1 drilling hole - 3 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1112,
                "name" => "1 drilling hole - 3 mm (top middle - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top middle - 10 mm edge)"
            ],
            [
                "id" => 1113,
                "name" => "1 drilling hole - 3 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top right - 10 mm edge)"
            ],
            [
                "id" => 1114,
                "name" => "1 drilling hole - 5 mm (top centre - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top centre - 10 mm edge)"
            ],
            [
                "id" => 1115,
                "name" => "1 drilling hole - 5 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1116,
                "name" => "1 drilling hole - 5 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top right - 10 mm edge)"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1107,
                "name" => "4 rounded corners 3.5 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 3.5 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ]
        ]
    ]
];

$dataFlyer    = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 1039,
                "name" => "297 x 420 mm (DIN A3 portrait)",
                "order_connect_value" => "297 x 420 mm (DIN A3 portrait)",
                "data" => [
                    "width" => 297,
                    "height" => 420
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1045,
                "name" => "74 x 105 mm (DIN A7 portrait)",
                "order_connect_value" => "74 x 105 mm (DIN A7 portrait)",
                "data" => [
                    "width" => 74,
                    "height" => 105
                ]
            ],
            [
                "id" => 1042,
                "name" => "52 x 74 mm (DIN A8 portrait)",
                "order_connect_value" => "52 x 74 mm (DIN A8 portrait)",
                "data" => [
                    "width" => 52,
                    "height" => 74
                ]
            ],
            [
                "id" => 1040,
                "name" => "420 x 297 mm (DIN A3 landscape)",
                "order_connect_value" => "420 x 297 mm (DIN A3 landscape)",
                "data" => [
                    "width" => 420,
                    "height" => 297
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1049,
                "name" => "105 x 74 mm (DIN A7 landscape)",
                "order_connect_value" => "105 x 74 mm (DIN A7 landscape)",
                "data" => [
                    "width" => 105,
                    "height" => 74
                ]
            ],
            [
                "id" => 1044,
                "name" => "74 x 52 mm (DIN A8 landscape)",
                "order_connect_value" => "74 x 52 mm (DIN A8 landscape)",
                "data" => [
                    "width" => 74,
                    "height" => 52
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 1048,
                "name" => "98 x 98 mm (S98)",
                "order_connect_value" => "98 x 98 mm (S98)",
                "data" => [
                    "width" => 98,
                    "height" => 98
                ]
            ],
            [
                "id" => 1041,
                "name" => "50 x 90 mm (50 x 90 portrait)",
                "order_connect_value" => "50 x 90 mm (50 x 90 portrait)",
                "data" => [
                    "width" => 50,
                    "height" => 90
                ]
            ],
            [
                "id" => 1043,
                "name" => "55 x 85 mm (55 x 85 portrait)",
                "order_connect_value" => "55 x 85 mm (55 x 85 portrait)",
                "data" => [
                    "width" => 55,
                    "height" => 85
                ]
            ],
            [
                "id" => 1046,
                "name" => "85 x 55 mm (55 x 85 landscape)",
                "order_connect_value" => "85 x 55 mm (55 x 85 landscape)",
                "data" => [
                    "width" => 85,
                    "height" => 55
                ]
            ],
            [
                "id" => 1047,
                "name" => "90 x 50 mm (50 x 90 landscape)",
                "order_connect_value" => "90 x 50 mm (50 x 90 landscape)",
                "data" => [
                    "width" => 90,
                    "height" => 50
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            [
                "id" => 1023,
                "name" => "2",
                "order_connect_value" => 2
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 849,
                "name" => "4/1c",
                "order_connect_value" => "4/1c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1086,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ],
            [
                "id" => 1098,
                "name" => "240 g/m² Multicard 1S",
                "order_connect_value" => "240 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 240,
                    "thickness" => 365
                ]
            ],
            [
                "id" => 1099,
                "name" => "250 g/m² Multicard 1S",
                "order_connect_value" => "250 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 1100,
                "name" => "300 g/m² Multicard 1S",
                "order_connect_value" => "300 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 360
                ]
            ],
            [
                "id" => 1101,
                "name" => "350 g/m² Multicard 1S",
                "order_connect_value" => "350 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 425
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1117,
                "name" => "400 g/m² coated gloss",
                "order_connect_value" => "400 g/m² coated gloss",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1118,
                "name" => "400 g/m² coated matt",
                "order_connect_value" => "400 g/m² coated matt",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 408
                ]
            ]
        ]
    ],
    [
        "id" => 40,
        "name" => "Laminating",
        "required" => false,
        "values" => [
            [
                "id" => 1031,
                "name" => "1-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1032,
                "name" => "1-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1033,
                "name" => "1-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1034,
                "name" => "1-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1035,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1036,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1037,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1038,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 47,
        "name" => "Drilling holes",
        "required" => false,
        "values" => [
            [
                "id" => 1080,
                "name" => "2 drilling holes - 6 mm",
                "order_connect_value" => "2 drilling holes - 6 mm"
            ],
            [
                "id" => 1081,
                "name" => "4 drilling holes - 6 mm",
                "order_connect_value" => "4 drilling holes - 6 mm"
            ],
            [
                "id" => 1111,
                "name" => "1 drilling hole - 3 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1112,
                "name" => "1 drilling hole - 3 mm (top middle - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top middle - 10 mm edge)"
            ],
            [
                "id" => 1113,
                "name" => "1 drilling hole - 3 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 3 mm (top right - 10 mm edge)"
            ],
            [
                "id" => 1114,
                "name" => "1 drilling hole - 5 mm (top centre - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top centre - 10 mm edge)"
            ],
            [
                "id" => 1115,
                "name" => "1 drilling hole - 5 mm (top left - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top left - 10 mm edge)"
            ],
            [
                "id" => 1116,
                "name" => "1 drilling hole - 5 mm (top right - 10 mm edge)",
                "additional_production_days" => 1,
                "order_connect_value" => "1 drilling hole - 5 mm (top right - 10 mm edge)"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1107,
                "name" => "4 rounded corners 3.5 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 3.5 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ]
        ]
    ]
];

$dataFolder = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ],
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 1045,
                "name" => "74 x 105 mm (DIN A7 portrait)",
                "order_connect_value" => "74 x 105 mm (DIN A7 portrait)",
                "data" => [
                    "width" => 74,
                    "height" => 105
                ]
            ],
            [
                "id" => 1048,
                "name" => "98 x 98 mm (S98)",
                "order_connect_value" => "98 x 98 mm (S98)",
                "data" => [
                    "width" => 98,
                    "height" => 98
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1049,
                "name" => "105 x 74 mm (DIN A7 landscape)",
                "order_connect_value" => "105 x 74 mm (DIN A7 landscape)",
                "data" => [
                    "width" => 105,
                    "height" => 74
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1133,
                "name" => "115 x 180 mm (Roman 1)",
                "order_connect_value" => "115 x 180 mm (Roman 1)",
                "data" => [
                    "width" => 115,
                    "height" => 180
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1134,
                "name" => "125 x 190 mm (Roman 2)",
                "order_connect_value" => "125 x 190 mm (Roman 2)",
                "data" => [
                    "width" => 125,
                    "height" => 190
                ]
            ],
            [
                "id" => 1135,
                "name" => "125 x 200 mm (Roman 3)",
                "order_connect_value" => "125 x 200 mm (Roman 3)",
                "data" => [
                    "width" => 125,
                    "height" => 200
                ]
            ],
            [
                "id" => 1136,
                "name" => "135 x 215 mm (Roman 4)",
                "order_connect_value" => "135 x 215 mm (Roman 4)",
                "data" => [
                    "width" => 135,
                    "height" => 215
                ]
            ],
            [
                "id" => 1137,
                "name" => "140 x 215 mm (Roman 5)",
                "order_connect_value" => "140 x 215 mm (Roman 5)",
                "data" => [
                    "width" => 140,
                    "height" => 215
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1086,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1099,
                "name" => "250 g/m² Multicard 1S",
                "order_connect_value" => "250 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 1100,
                "name" => "300 g/m² Multicard 1S",
                "order_connect_value" => "300 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 360
                ]
            ],
            [
                "id" => 1101,
                "name" => "350 g/m² Multicard 1S",
                "order_connect_value" => "350 g/m² Multicard 1S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 425
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ]
        ]
    ],
    [
        "id" => 52,
        "name" => "Folding",
        "required" => true,
        "values" => [
            [
                "id" => 1141,
                "name" => "Single horizontal top fold with 4 pages",
                "order_connect_value" => "Single horizontal top fold with 4 pages"
            ],
            [
                "id" => 1139,
                "name" => "Single fold left with 4 pages",
                "order_connect_value" => "Single fold left with 4 pages"
            ],
            [
                "id" => 1170,
                "name" => "Wrap fold with 6 pages",
                "order_connect_value" => "Wrap fold with 6 pages"
            ],
            [
                "id" => 1171,
                "name" => "Zigzag fold with 6 pages",
                "order_connect_value" => "Zigzag fold with 6 pages"
            ]
        ]
    ],
    [
        "id" => 44,
        "name" => "Laminating of Content",
        "required" => false,
        "values" => [
            [
                "id" => 1068,
                "name" => "1-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1069,
                "name" => "1-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1070,
                "name" => "1-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1071,
                "name" => "1-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1072,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1073,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1074,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1075,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 57,
        "name" => "Plano delivery",
        "required" => false,
        "values" => [
            [
                "id" => 1168,
                "name" => "1",
                "order_connect_value" => 1
            ],
            [
                "id" => 1169,
                "name" => "2",
                "order_connect_value" => 2
            ]
        ]
    ]
];

$dataLaminatedWireOBrochure = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 1024, "name" => "4", "order_connect_value" => 4],
            ["id" => 1025, "name" => "6", "order_connect_value" => 6],
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 787, "name" => "10", "order_connect_value" => 10],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 788, "name" => "14", "order_connect_value" => 14],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 789, "name" => "18", "order_connect_value" => 18],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1117,
                "name" => "400 g/m² coated gloss",
                "order_connect_value" => "400 g/m² coated gloss",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1118,
                "name" => "400 g/m² coated matt",
                "order_connect_value" => "400 g/m² coated matt",
                "data" => [
                    "grammage" => 400,
                    "thickness" => 408
                ]
            ]
        ]
    ],
    [
        "id" => 31,
        "name" => "Wire-O Binding",
        "required" => true,
        "values" => [
            [
                "id" => 778,
                "name" => "Wire-O binding, binding left, colour black",
                "order_connect_value" => "Wire-O binding, binding left, colour black"
            ],
            [
                "id" => 779,
                "name" => "Wire-O binding, binding left, colour silver",
                "order_connect_value" => "Wire-O binding, binding left, colour silver"
            ],
            [
                "id" => 780,
                "name" => "Wire-O binding, binding left, colour white",
                "order_connect_value" => "Wire-O binding, binding left, colour white"
            ]
        ]
    ],
    [
        "id" => 44,
        "name" => "Laminating of Content",
        "required" => true,
        "values" => [
            [
                "id" => 1072,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1073,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1074,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1075,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 33,
        "name" => "Cover of Wire-O Front",
        "required" => false,
        "values" => [
            [
                "id" => 1082,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1083,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ]
        ]
    ],
    [
        "id" => 48,
        "name" => "Cover of Wire-O Back",
        "required" => false,
        "values" => [
            [
                "id" => 1084,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1085,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ],
            [
                "id" => 1109,
                "name" => "2 rounded corners on the open side - 10 mm radius\r\n",
                "additional_production_days" => 2,
                "order_connect_value" => "2 rounded corners on the open side - 10 mm radius\r\n"
            ],
            [
                "id" => 1110,
                "name" => "2 rounded corners on the open side - 7 mm radius\r\n",
                "additional_production_days" => 2,
                "order_connect_value" => "2 rounded corners on the open side - 7 mm radius\r\n"
            ]
        ]
    ]
];

$dataNotebookWireO = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ]
        ]
    ],
    [
        "id" => 31,
        "name" => "Wire-O Binding",
        "required" => true,
        "values" => [
            [
                "id" => 778,
                "name" => "Wire-O binding, binding left, colour black",
                "order_connect_value" => "Wire-O binding, binding left, colour black"
            ],
            [
                "id" => 779,
                "name" => "Wire-O binding, binding left, colour silver",
                "order_connect_value" => "Wire-O binding, binding left, colour silver"
            ],
            [
                "id" => 780,
                "name" => "Wire-O binding, binding left, colour white",
                "order_connect_value" => "Wire-O binding, binding left, colour white"
            ],
            [
                "id" => 1124,
                "name" => "Wire-O binding, binding top, colour black",
                "order_connect_value" => "Wire-O binding, binding top, colour black"
            ],
            [
                "id" => 1125,
                "name" => "Wire-O binding, binding top, colour silver",
                "order_connect_value" => "Wire-O binding, binding top, colour silver"
            ],
            [
                "id" => 1126,
                "name" => "Wire-O binding, binding top, colour white",
                "order_connect_value" => "Wire-O binding, binding top, colour white"
            ]
        ]
    ],
    [
        "id" => 48,
        "name" => "Cover of Wire-O Back",
        "required" => true,
        "values" => [
            [
                "id" => 1088,
                "name" => "400 g/m² greyboard",
                "order_connect_value" => "400 g/m² greyboard"
            ],
            [
                "id" => 1089,
                "name" => "600 g/m² greyboard",
                "order_connect_value" => "600 g/m² greyboard"
            ]
        ]
    ],
    [
        "id" => 51,
        "name" => "Page number of front",
        "required" => true,
        "values" => [
            [
                "id" => 1138,
                "name" => "2",
                "order_connect_value" => 2
            ]
        ]
    ],
    [
        "id" => 54,
        "name" => "Color of front",
        "required" => true,
        "values" => [
            [
                "id" => 1144,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 1146,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 55,
        "name" => "Paper of front",
        "required" => true,
        "values" => [
            [
                "id" => 1147,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 1148,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 1149,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 1150,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1151,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 1152,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 1153,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1154,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 1155,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1156,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1157,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 1158,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1159,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ]
        ]
    ],
    [
        "id" => 56,
        "name" => "Laminating of Front",
        "required" => false,
        "values" => [
            [
                "id" => 1160,
                "name" => "1-sided anti-scratch matt lamination",
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1161,
                "name" => "1-sided gloss lamination",
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1162,
                "name" => "1-sided matt lamination",
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1163,
                "name" => "1-sided softtouch matt lamination",
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1164,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1165,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1166,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1167,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            [
                "id" => 797,
                "name" => "50",
                "order_connect_value" => 50
            ],
            [
                "id" => 810,
                "name" => "80",
                "order_connect_value" => 80
            ],
            [
                "id" => 820,
                "name" => "100",
                "order_connect_value" => 100
            ],
            [
                "id" => 902,
                "name" => "160",
                "order_connect_value" => 160
            ],
            [
                "id" => 922,
                "name" => "200",
                "order_connect_value" => 200
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ]
        ]
    ]
];

$dataPrintedBinderFiller = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 1045,
                "name" => "74 x 105 mm (DIN A7 portrait)",
                "order_connect_value" => "74 x 105 mm (DIN A7 portrait)",
                "data" => [
                    "width" => 74,
                    "height" => 105
                ]
            ],
            [
                "id" => 1048,
                "name" => "98 x 98 mm (S98)",
                "order_connect_value" => "98 x 98 mm (S98)",
                "data" => [
                    "width" => 98,
                    "height" => 98
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1049,
                "name" => "105 x 74 mm (DIN A7 landscape)",
                "order_connect_value" => "105 x 74 mm (DIN A7 landscape)",
                "data" => [
                    "width" => 105,
                    "height" => 74
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 1039,
                "name" => "297 x 420 mm (DIN A3 portrait)",
                "order_connect_value" => "297 x 420 mm (DIN A3 portrait)",
                "data" => [
                    "width" => 297,
                    "height" => 420
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ],
            [
                "id" => 1040,
                "name" => "420 x 297 mm (DIN A3 landscape)",
                "order_connect_value" => "420 x 297 mm (DIN A3 landscape)",
                "data" => [
                    "width" => 420,
                    "height" => 297
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 1024, "name" => "4", "order_connect_value" => 4],
            ["id" => 1025, "name" => "6", "order_connect_value" => 6],
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 787, "name" => "10", "order_connect_value" => 10],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 788, "name" => "14", "order_connect_value" => 14],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 789, "name" => "18", "order_connect_value" => 18],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72],
            ["id" => 807, "name" => "74", "order_connect_value" => 74],
            ["id" => 808, "name" => "76", "order_connect_value" => 76],
            ["id" => 809, "name" => "78", "order_connect_value" => 78],
            ["id" => 810, "name" => "80", "order_connect_value" => 80],
            ["id" => 811, "name" => "82", "order_connect_value" => 82],
            ["id" => 812, "name" => "84", "order_connect_value" => 84],
            ["id" => 813, "name" => "86", "order_connect_value" => 86],
            ["id" => 814, "name" => "88", "order_connect_value" => 88],
            ["id" => 815, "name" => "90", "order_connect_value" => 90],
            ["id" => 816, "name" => "92", "order_connect_value" => 92],
            ["id" => 817, "name" => "94", "order_connect_value" => 94],
            ["id" => 818, "name" => "96", "order_connect_value" => 96],
            ["id" => 819, "name" => "98", "order_connect_value" => 98],
            ["id" => 820, "name" => "100", "order_connect_value" => 100],
            ["id" => 821, "name" => "102", "order_connect_value" => 102],
            ["id" => 822, "name" => "104", "order_connect_value" => 104],
            ["id" => 823, "name" => "106", "order_connect_value" => 106],
            ["id" => 824, "name" => "108", "order_connect_value" => 108],
            ["id" => 825, "name" => "110", "order_connect_value" => 110],
            ["id" => 826, "name" => "112", "order_connect_value" => 112],
            ["id" => 827, "name" => "114", "order_connect_value" => 114],
            ["id" => 828, "name" => "116", "order_connect_value" => 116],
            ["id" => 829, "name" => "118", "order_connect_value" => 118],
            ["id" => 830, "name" => "120", "order_connect_value" => 120],
            ["id" => 831, "name" => "122", "order_connect_value" => 122],
            ["id" => 832, "name" => "124", "order_connect_value" => 124],
            ["id" => 833, "name" => "126", "order_connect_value" => 126],
            ["id" => 834, "name" => "128", "order_connect_value" => 128],
            ["id" => 835, "name" => "130", "order_connect_value" => 130],
            ["id" => 836, "name" => "132", "order_connect_value" => 132],
            ["id" => 837, "name" => "134", "order_connect_value" => 134],
            ["id" => 838, "name" => "136", "order_connect_value" => 136],
            ["id" => 839, "name" => "138", "order_connect_value" => 138],
            ["id" => 840, "name" => "140", "order_connect_value" => 140],
            ["id" => 841, "name" => "142", "order_connect_value" => 142],
            ["id" => 842, "name" => "144", "order_connect_value" => 144],
            ["id" => 843, "name" => "146", "order_connect_value" => 146],
            ["id" => 844, "name" => "148", "order_connect_value" => 148],
            ["id" => 845, "name" => "150", "order_connect_value" => 150],
            ["id" => 880, "name" => "152", "order_connect_value" => 152],
            ["id" => 899, "name" => "154", "order_connect_value" => 154],
            ["id" => 900, "name" => "156", "order_connect_value" => 156],
            ["id" => 901, "name" => "158", "order_connect_value" => 158],
            ["id" => 902, "name" => "160", "order_connect_value" => 160],
            ["id" => 903, "name" => "162", "order_connect_value" => 162],
            ["id" => 904, "name" => "164", "order_connect_value" => 164],
            ["id" => 905, "name" => "166", "order_connect_value" => 166],
            ["id" => 906, "name" => "168", "order_connect_value" => 168],
            ["id" => 907, "name" => "170", "order_connect_value" => 170],
            ["id" => 908, "name" => "172", "order_connect_value" => 172],
            ["id" => 909, "name" => "174", "order_connect_value" => 174],
            ["id" => 910, "name" => "176", "order_connect_value" => 176],
            ["id" => 911, "name" => "178", "order_connect_value" => 178],
            ["id" => 912, "name" => "180", "order_connect_value" => 180],
            ["id" => 913, "name" => "182", "order_connect_value" => 182],
            ["id" => 914, "name" => "184", "order_connect_value" => 184],
            ["id" => 915, "name" => "186", "order_connect_value" => 186],
            ["id" => 916, "name" => "188", "order_connect_value" => 188],
            ["id" => 917, "name" => "190", "order_connect_value" => 190],
            ["id" => 918, "name" => "192", "order_connect_value" => 192],
            ["id" => 919, "name" => "194", "order_connect_value" => 194],
            ["id" => 920, "name" => "196", "order_connect_value" => 196],
            ["id" => 921, "name" => "198", "order_connect_value" => 198],
            ["id" => 922, "name" => "200", "order_connect_value" => 200],
            ["id" => 923, "name" => "202", "order_connect_value" => 202],
            ["id" => 924, "name" => "204", "order_connect_value" => 204],
            ["id" => 925, "name" => "206", "order_connect_value" => 206],
            ["id" => 926, "name" => "208", "order_connect_value" => 208],
            ["id" => 927, "name" => "210", "order_connect_value" => 210],
            ["id" => 928, "name" => "212", "order_connect_value" => 212],
            ["id" => 929, "name" => "214", "order_connect_value" => 214],
            ["id" => 930, "name" => "216", "order_connect_value" => 216],
            ["id" => 931, "name" => "218", "order_connect_value" => 218],
            ["id" => 932, "name" => "220", "order_connect_value" => 220],
            ["id" => 933, "name" => "222", "order_connect_value" => 222],
            ["id" => 934, "name" => "224", "order_connect_value" => 224],
            ["id" => 935, "name" => "226", "order_connect_value" => 226],
            ["id" => 936, "name" => "228", "order_connect_value" => 228],
            ["id" => 937, "name" => "230", "order_connect_value" => 230],
            ["id" => 938, "name" => "232", "order_connect_value" => 232],
            ["id" => 939, "name" => "234", "order_connect_value" => 234],
            ["id" => 940, "name" => "236", "order_connect_value" => 236],
            ["id" => 941, "name" => "238", "order_connect_value" => 238],
            ["id" => 942, "name" => "240", "order_connect_value" => 240],
            ["id" => 943, "name" => "242", "order_connect_value" => 242],
            ["id" => 944, "name" => "244", "order_connect_value" => 244],
            ["id" => 945, "name" => "246", "order_connect_value" => 246],
            ["id" => 946, "name" => "248", "order_connect_value" => 248],
            ["id" => 947, "name" => "250", "order_connect_value" => 250],
            ["id" => 948, "name" => "252", "order_connect_value" => 252],
            ["id" => 949, "name" => "254", "order_connect_value" => 254],
            ["id" => 950, "name" => "256", "order_connect_value" => 256],
            ["id" => 951, "name" => "258", "order_connect_value" => 258],
            ["id" => 952, "name" => "260", "order_connect_value" => 260],
            ["id" => 953, "name" => "262", "order_connect_value" => 262],
            ["id" => 954, "name" => "264", "order_connect_value" => 264],
            ["id" => 955, "name" => "266", "order_connect_value" => 266],
            ["id" => 956, "name" => "268", "order_connect_value" => 268],
            ["id" => 957, "name" => "270", "order_connect_value" => 270],
            ["id" => 958, "name" => "272", "order_connect_value" => 272],
            ["id" => 959, "name" => "274", "order_connect_value" => 274],
            ["id" => 960, "name" => "276", "order_connect_value" => 276],
            ["id" => 961, "name" => "278", "order_connect_value" => 278],
            ["id" => 962, "name" => "280", "order_connect_value" => 280],
            ["id" => 963, "name" => "282", "order_connect_value" => 282],
            ["id" => 964, "name" => "284", "order_connect_value" => 284],
            ["id" => 965, "name" => "286", "order_connect_value" => 286],
            ["id" => 966, "name" => "288", "order_connect_value" => 288],
            ["id" => 967, "name" => "290", "order_connect_value" => 290],
            ["id" => 968, "name" => "292", "order_connect_value" => 292],
            ["id" => 969, "name" => "294", "order_connect_value" => 294],
            ["id" => 970, "name" => "296", "order_connect_value" => 296],
            ["id" => 971, "name" => "298", "order_connect_value" => 298],
            ["id" => 972, "name" => "300", "order_connect_value" => 300],
            ["id" => 973, "name" => "302", "order_connect_value" => 302],
            ["id" => 974, "name" => "304", "order_connect_value" => 304],
            ["id" => 975, "name" => "306", "order_connect_value" => 306],
            ["id" => 976, "name" => "308", "order_connect_value" => 308],
            ["id" => 977, "name" => "310", "order_connect_value" => 310],
            ["id" => 978, "name" => "312", "order_connect_value" => 312],
            ["id" => 979, "name" => "314", "order_connect_value" => 314],
            ["id" => 980, "name" => "316", "order_connect_value" => 316],
            ["id" => 981, "name" => "318", "order_connect_value" => 318],
            ["id" => 982, "name" => "320", "order_connect_value" => 320],
            ["id" => 983, "name" => "322", "order_connect_value" => 322],
            ["id" => 984, "name" => "324", "order_connect_value" => 324],
            ["id" => 985, "name" => "326", "order_connect_value" => 326],
            ["id" => 986, "name" => "328", "order_connect_value" => 328],
            ["id" => 987, "name" => "330", "order_connect_value" => 330],
            ["id" => 988, "name" => "332", "order_connect_value" => 332],
            ["id" => 989, "name" => "334", "order_connect_value" => 334],
            ["id" => 990, "name" => "336", "order_connect_value" => 336],
            ["id" => 991, "name" => "338", "order_connect_value" => 338],
            ["id" => 992, "name" => "340", "order_connect_value" => 340],
            ["id" => 993, "name" => "342", "order_connect_value" => 342],
            ["id" => 994, "name" => "344", "order_connect_value" => 344],
            ["id" => 995, "name" => "346", "order_connect_value" => 346],
            ["id" => 996, "name" => "348", "order_connect_value" => 348],
            ["id" => 997, "name" => "350", "order_connect_value" => 350],
            ["id" => 998, "name" => "352", "order_connect_value" => 352],
            ["id" => 999, "name" => "354", "order_connect_value" => 354],
            ["id" => 1000, "name" => "356", "order_connect_value" => 356],
            ["id" => 1001, "name" => "358", "order_connect_value" => 358],
            ["id" => 1002, "name" => "360", "order_connect_value" => 360],
            ["id" => 1003, "name" => "362", "order_connect_value" => 362],
            ["id" => 1004, "name" => "364", "order_connect_value" => 364],
            ["id" => 1005, "name" => "366", "order_connect_value" => 366],
            ["id" => 1006, "name" => "368", "order_connect_value" => 368],
            ["id" => 1007, "name" => "370", "order_connect_value" => 370],
            ["id" => 1008, "name" => "372", "order_connect_value" => 372],
            ["id" => 1009, "name" => "374", "order_connect_value" => 374],
            ["id" => 1010, "name" => "376", "order_connect_value" => 376],
            ["id" => 1011, "name" => "378", "order_connect_value" => 378],
            ["id" => 1012, "name" => "380", "order_connect_value" => 380],
            ["id" => 1013, "name" => "382", "order_connect_value" => 382],
            ["id" => 1014, "name" => "384", "order_connect_value" => 384],
            ["id" => 1015, "name" => "386", "order_connect_value" => 386],
            ["id" => 1016, "name" => "388", "order_connect_value" => 388],
            ["id" => 1017, "name" => "390", "order_connect_value" => 390],
            ["id" => 1018, "name" => "392", "order_connect_value" => 392],
            ["id" => 1019, "name" => "394", "order_connect_value" => 394],
            ["id" => 1020, "name" => "396", "order_connect_value" => 396],
            ["id" => 1021, "name" => "398", "order_connect_value" => 398],
            ["id" => 1022, "name" => "400", "order_connect_value" => 400]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 849,
                "name" => "4/1c",
                "order_connect_value" => "4/1c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ]
        ]
    ],
    [
        "id" => 44,
        "name" => "Laminating of Content",
        "required" => false,
        "values" => [
            [
                "id" => 1068,
                "name" => "1-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1069,
                "name" => "1-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1070,
                "name" => "1-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1071,
                "name" => "1-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1072,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1073,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1074,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1075,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 2,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 47,
        "name" => "Drilling holes",
        "required" => false,
        "values" => [
            [
                "id" => 1080,
                "name" => "2 drilling holes - 6 mm",
                "order_connect_value" => "2 drilling holes - 6 mm"
            ],
            [
                "id" => 1081,
                "name" => "4 drilling holes - 6 mm",
                "order_connect_value" => "4 drilling holes - 6 mm"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1107,
                "name" => "4 rounded corners 3.5 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 3.5 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ]
        ]
    ]
];

$dataSaddleStitchedBrochure = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1134,
                "name" => "125 x 190 mm (Roman 2)",
                "order_connect_value" => "125 x 190 mm (Roman 2)",
                "data" => [
                    "width" => 125,
                    "height" => 190
                ]
            ]
        ]
    ],
    [
        "id" => 34,
        "name" => "Saddle stitching",
        "required" => true,
        "values" => [
            [
                "id" => 1026,
                "name" => "Saddle stitching, binding left, 2x normal",
                "order_connect_value" => "Saddle stitching, binding left, 2x normal"
            ]
        ]
    ],
    [
        "id" => 30,
        "name" => "Page number of cover",
        "required" => true,
        "values" => [
            [
                "id" => 776,
                "name" => "4",
                "order_connect_value" => 4
            ]
        ]
    ],
    [
        "id" => 26,
        "name" => "Color of Cover",
        "required" => true,
        "values" => [
            [
                "id" => 854,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 853,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 855,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 772,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 24,
        "name" => "Paper of cover",
        "required" => true,
        "values" => [
            [
                "id" => 857,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 865,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 775,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 860,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 864,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 856,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 866,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 773,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 861,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 867,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 891,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 892,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 893,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 868,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 869,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 774,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 862,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 1087,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ],
            [
                "id" => 895,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 896,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 897,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ]
        ]
    ],
    [
        "id" => 43,
        "name" => "Laminating of Cover",
        "required" => false,
        "values" => [
            [
                "id" => 1060,
                "name" => "1-sided anti-scratch matt lamination",
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1061,
                "name" => "1-sided gloss lamination",
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1062,
                "name" => "1-sided matt lamination",
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1063,
                "name" => "1-sided softtouch matt lamination",
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1064,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1065,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1066,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1067,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            [
                "id" => 1024,
                "name" => "4",
                "order_connect_value" => 4
            ],
            [
                "id" => 758,
                "name" => "8",
                "order_connect_value" => 8
            ],
            [
                "id" => 759,
                "name" => "12",
                "order_connect_value" => 12
            ],
            [
                "id" => 760,
                "name" => "16",
                "order_connect_value" => 16
            ],
            [
                "id" => 761,
                "name" => "20",
                "order_connect_value" => 20
            ],
            [
                "id" => 762,
                "name" => "24",
                "order_connect_value" => 24
            ],
            [
                "id" => 763,
                "name" => "28",
                "order_connect_value" => 28
            ],
            [
                "id" => 764,
                "name" => "32",
                "order_connect_value" => 32
            ],
            [
                "id" => 765,
                "name" => "36",
                "order_connect_value" => 36
            ],
            [
                "id" => 766,
                "name" => "40",
                "order_connect_value" => 40
            ],
            [
                "id" => 767,
                "name" => "44",
                "order_connect_value" => 44
            ],
            [
                "id" => 768,
                "name" => "48",
                "order_connect_value" => 48
            ],
            [
                "id" => 769,
                "name" => "52",
                "order_connect_value" => 52
            ],
            [
                "id" => 770,
                "name" => "56",
                "order_connect_value" => 56
            ],
            [
                "id" => 800,
                "name" => "60",
                "order_connect_value" => 60
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ]
        ]
    ]
];

$dataSaddleStitchedBrochureSelfcover = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 802, "name" => "64", "order_connect_value" => 64]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ]
        ]
    ],
    [
        "id" => 34,
        "name" => "Saddle stitching",
        "required" => true,
        "values" => [
            [
                "id" => 1026,
                "name" => "Saddle stitching, binding left, 2x normal",
                "order_connect_value" => "Saddle stitching, binding left, 2x normal"
            ]
        ]
    ]
];

$dataWireOBrochure = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ],
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ]
        ]
    ],
    [
        "id" => 31,
        "name" => "Wire-O Binding",
        "required" => true,
        "values" => [
            [
                "id" => 778,
                "name" => "Wire-O binding, binding left, colour black",
                "order_connect_value" => "Wire-O binding, binding left, colour black"
            ],
            [
                "id" => 779,
                "name" => "Wire-O binding, binding left, colour silver",
                "order_connect_value" => "Wire-O binding, binding left, colour silver"
            ],
            [
                "id" => 780,
                "name" => "Wire-O binding, binding left, colour white",
                "order_connect_value" => "Wire-O binding, binding left, colour white"
            ],
            [
                "id" => 1124,
                "name" => "Wire-O binding, binding top, colour black",
                "order_connect_value" => "Wire-O binding, binding top, colour black"
            ],
            [
                "id" => 1125,
                "name" => "Wire-O binding, binding top, colour silver",
                "order_connect_value" => "Wire-O binding, binding top, colour silver"
            ],
            [
                "id" => 1126,
                "name" => "Wire-O binding, binding top, colour white",
                "order_connect_value" => "Wire-O binding, binding top, colour white"
            ]
        ]
    ],
    [
        "id" => 33,
        "name" => "Cover of Wire-O Front",
        "required" => false,
        "values" => [
            [
                "id" => 1082,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1083,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ]
        ]
    ],
    [
        "id" => 48,
        "name" => "Cover of Wire-O Back",
        "required" => false,
        "values" => [
            [
                "id" => 1088,
                "name" => "400 g/m² greyboard",
                "order_connect_value" => "400 g/m² greyboard"
            ],
            [
                "id" => 1089,
                "name" => "600 g/m² greyboard",
                "order_connect_value" => "600 g/m² greyboard"
            ],
            [
                "id" => 1084,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1085,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ]
        ]
    ],
    [
        "id" => 26,
        "name" => "Color of Cover",
        "required" => true,
        "values" => [
            [
                "id" => 772,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 853,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 854,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 855,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ]
        ]
    ],
    [
        "id" => 30,
        "name" => "Page number of cover",
        "required" => true,
        "values" => [
            [
                "id" => 776,
                "name" => "4",
                "order_connect_value" => 4
            ]
        ]
    ],
    [
        "id" => 24,
        "name" => "Paper of cover",
        "required" => true,
        "values" => [
            [
                "id" => 775,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 773,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 774,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 860,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 861,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 862,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 857,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 865,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 864,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 856,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 866,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 867,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 868,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 869,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 891,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 892,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 893,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 894,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 895,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 896,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 897,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1093,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1095,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1097,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1087,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ]
        ]
    ],
    [
        "id" => 43,
        "name" => "Laminating of Cover",
        "required" => false,
        "values" => [
            [
                "id" => 1060,
                "name" => "1-sided anti-scratch matt lamination",
                "order_connect_value" => "1-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1061,
                "name" => "1-sided gloss lamination",
                "order_connect_value" => "1-sided gloss lamination"
            ],
            [
                "id" => 1062,
                "name" => "1-sided matt lamination",
                "order_connect_value" => "1-sided matt lamination"
            ],
            [
                "id" => 1063,
                "name" => "1-sided softtouch matt lamination",
                "order_connect_value" => "1-sided softtouch matt lamination"
            ],
            [
                "id" => 1064,
                "name" => "2-sided anti-scratch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided anti-scratch matt lamination"
            ],
            [
                "id" => 1065,
                "name" => "2-sided gloss lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided gloss lamination"
            ],
            [
                "id" => 1066,
                "name" => "2-sided matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided matt lamination"
            ],
            [
                "id" => 1067,
                "name" => "2-sided softtouch matt lamination",
                "additional_production_days" => 1,
                "order_connect_value" => "2-sided softtouch matt lamination"
            ]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 787, "name" => "10", "order_connect_value" => 10],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 788, "name" => "14", "order_connect_value" => 14],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 789, "name" => "18", "order_connect_value" => 18],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72],
            ["id" => 807, "name" => "74", "order_connect_value" => 74],
            ["id" => 808, "name" => "76", "order_connect_value" => 76],
            ["id" => 809, "name" => "78", "order_connect_value" => 78],
            ["id" => 810, "name" => "80", "order_connect_value" => 80],
            ["id" => 811, "name" => "82", "order_connect_value" => 82],
            ["id" => 812, "name" => "84", "order_connect_value" => 84],
            ["id" => 813, "name" => "86", "order_connect_value" => 86],
            ["id" => 814, "name" => "88", "order_connect_value" => 88],
            ["id" => 815, "name" => "90", "order_connect_value" => 90],
            ["id" => 816, "name" => "92", "order_connect_value" => 92],
            ["id" => 817, "name" => "94", "order_connect_value" => 94],
            ["id" => 818, "name" => "96", "order_connect_value" => 96],
            ["id" => 819, "name" => "98", "order_connect_value" => 98],
            ["id" => 820, "name" => "100", "order_connect_value" => 100],
            ["id" => 821, "name" => "102", "order_connect_value" => 102],
            ["id" => 822, "name" => "104", "order_connect_value" => 104],
            ["id" => 823, "name" => "106", "order_connect_value" => 106],
            ["id" => 824, "name" => "108", "order_connect_value" => 108],
            ["id" => 825, "name" => "110", "order_connect_value" => 110],
            ["id" => 826, "name" => "112", "order_connect_value" => 112],
            ["id" => 827, "name" => "114", "order_connect_value" => 114],
            ["id" => 828, "name" => "116", "order_connect_value" => 116],
            ["id" => 829, "name" => "118", "order_connect_value" => 118],
            ["id" => 830, "name" => "120", "order_connect_value" => 120],
            ["id" => 831, "name" => "122", "order_connect_value" => 122],
            ["id" => 832, "name" => "124", "order_connect_value" => 124],
            ["id" => 833, "name" => "126", "order_connect_value" => 126],
            ["id" => 834, "name" => "128", "order_connect_value" => 128],
            ["id" => 835, "name" => "130", "order_connect_value" => 130],
            ["id" => 836, "name" => "132", "order_connect_value" => 132],
            ["id" => 837, "name" => "134", "order_connect_value" => 134],
            ["id" => 838, "name" => "136", "order_connect_value" => 136],
            ["id" => 839, "name" => "138", "order_connect_value" => 138],
            ["id" => 840, "name" => "140", "order_connect_value" => 140],
            ["id" => 841, "name" => "142", "order_connect_value" => 142],
            ["id" => 842, "name" => "144", "order_connect_value" => 144],
            ["id" => 843, "name" => "146", "order_connect_value" => 146],
            ["id" => 844, "name" => "148", "order_connect_value" => 148],
            ["id" => 845, "name" => "150", "order_connect_value" => 150],
            ["id" => 880, "name" => "152", "order_connect_value" => 152],
            ["id" => 899, "name" => "154", "order_connect_value" => 154],
            ["id" => 900, "name" => "156", "order_connect_value" => 156],
            ["id" => 901, "name" => "158", "order_connect_value" => 158],
            ["id" => 902, "name" => "160", "order_connect_value" => 160],
            ["id" => 903, "name" => "162", "order_connect_value" => 162],
            ["id" => 904, "name" => "164", "order_connect_value" => 164],
            ["id" => 905, "name" => "166", "order_connect_value" => 166],
            ["id" => 906, "name" => "168", "order_connect_value" => 168],
            ["id" => 907, "name" => "170", "order_connect_value" => 170],
            ["id" => 908, "name" => "172", "order_connect_value" => 172],
            ["id" => 909, "name" => "174", "order_connect_value" => 174],
            ["id" => 910, "name" => "176", "order_connect_value" => 176],
            ["id" => 911, "name" => "178", "order_connect_value" => 178],
            ["id" => 912, "name" => "180", "order_connect_value" => 180],
            ["id" => 913, "name" => "182", "order_connect_value" => 182],
            ["id" => 914, "name" => "184", "order_connect_value" => 184],
            ["id" => 915, "name" => "186", "order_connect_value" => 186],
            ["id" => 916, "name" => "188", "order_connect_value" => 188],
            ["id" => 917, "name" => "190", "order_connect_value" => 190],
            ["id" => 918, "name" => "192", "order_connect_value" => 192],
            ["id" => 919, "name" => "194", "order_connect_value" => 194],
            ["id" => 920, "name" => "196", "order_connect_value" => 196],
            ["id" => 921, "name" => "198", "order_connect_value" => 198],
            ["id" => 922, "name" => "200", "order_connect_value" => 200],
            ["id" => 923, "name" => "202", "order_connect_value" => 202],
            ["id" => 924, "name" => "204", "order_connect_value" => 204],
            ["id" => 925, "name" => "206", "order_connect_value" => 206],
            ["id" => 926, "name" => "208", "order_connect_value" => 208],
            ["id" => 927, "name" => "210", "order_connect_value" => 210],
            ["id" => 928, "name" => "212", "order_connect_value" => 212],
            ["id" => 929, "name" => "214", "order_connect_value" => 214],
            ["id" => 930, "name" => "216", "order_connect_value" => 216],
            ["id" => 931, "name" => "218", "order_connect_value" => 218],
            ["id" => 932, "name" => "220", "order_connect_value" => 220],
            ["id" => 933, "name" => "222", "order_connect_value" => 222],
            ["id" => 934, "name" => "224", "order_connect_value" => 224],
            ["id" => 935, "name" => "226", "order_connect_value" => 226],
            ["id" => 936, "name" => "228", "order_connect_value" => 228],
            ["id" => 937, "name" => "230", "order_connect_value" => 230],
            ["id" => 938, "name" => "232", "order_connect_value" => 232],
            ["id" => 939, "name" => "234", "order_connect_value" => 234],
            ["id" => 940, "name" => "236", "order_connect_value" => 236],
            ["id" => 941, "name" => "238", "order_connect_value" => 238],
            ["id" => 942, "name" => "240", "order_connect_value" => 240],
            ["id" => 943, "name" => "242", "order_connect_value" => 242],
            ["id" => 944, "name" => "244", "order_connect_value" => 244],
            ["id" => 945, "name" => "246", "order_connect_value" => 246],
            ["id" => 946, "name" => "248", "order_connect_value" => 248],
            ["id" => 947, "name" => "250", "order_connect_value" => 250],
            ["id" => 948, "name" => "252", "order_connect_value" => 252],
            ["id" => 949, "name" => "254", "order_connect_value" => 254],
            ["id" => 950, "name" => "256", "order_connect_value" => 256],
            ["id" => 951, "name" => "258", "order_connect_value" => 258],
            ["id" => 952, "name" => "260", "order_connect_value" => 260],
            ["id" => 953, "name" => "262", "order_connect_value" => 262],
            ["id" => 954, "name" => "264", "order_connect_value" => 264],
            ["id" => 955, "name" => "266", "order_connect_value" => 266],
            ["id" => 956, "name" => "268", "order_connect_value" => 268],
            ["id" => 957, "name" => "270", "order_connect_value" => 270],
            ["id" => 958, "name" => "272", "order_connect_value" => 272],
            ["id" => 959, "name" => "274", "order_connect_value" => 274],
            ["id" => 960, "name" => "276", "order_connect_value" => 276],
            ["id" => 961, "name" => "278", "order_connect_value" => 278],
            ["id" => 962, "name" => "280", "order_connect_value" => 280],
            ["id" => 963, "name" => "282", "order_connect_value" => 282],
            ["id" => 964, "name" => "284", "order_connect_value" => 284],
            ["id" => 965, "name" => "286", "order_connect_value" => 286],
            ["id" => 966, "name" => "288", "order_connect_value" => 288],
            ["id" => 967, "name" => "290", "order_connect_value" => 290],
            ["id" => 968, "name" => "292", "order_connect_value" => 292],
            ["id" => 969, "name" => "294", "order_connect_value" => 294],
            ["id" => 970, "name" => "296", "order_connect_value" => 296],
            ["id" => 971, "name" => "298", "order_connect_value" => 298],
            ["id" => 972, "name" => "300", "order_connect_value" => 300],
            ["id" => 973, "name" => "302", "order_connect_value" => 302],
            ["id" => 974, "name" => "304", "order_connect_value" => 304],
            ["id" => 975, "name" => "306", "order_connect_value" => 306],
            ["id" => 976, "name" => "308", "order_connect_value" => 308],
            ["id" => 977, "name" => "310", "order_connect_value" => 310],
            ["id" => 978, "name" => "312", "order_connect_value" => 312],
            ["id" => 979, "name" => "314", "order_connect_value" => 314],
            ["id" => 980, "name" => "316", "order_connect_value" => 316],
            ["id" => 981, "name" => "318", "order_connect_value" => 318],
            ["id" => 982, "name" => "320", "order_connect_value" => 320],
            ["id" => 983, "name" => "322", "order_connect_value" => 322],
            ["id" => 984, "name" => "324", "order_connect_value" => 324],
            ["id" => 985, "name" => "326", "order_connect_value" => 326],
            ["id" => 986, "name" => "328", "order_connect_value" => 328],
            ["id" => 987, "name" => "330", "order_connect_value" => 330],
            ["id" => 988, "name" => "332", "order_connect_value" => 332],
            ["id" => 989, "name" => "334", "order_connect_value" => 334],
            ["id" => 990, "name" => "336", "order_connect_value" => 336],
            ["id" => 991, "name" => "338", "order_connect_value" => 338],
            ["id" => 992, "name" => "340", "order_connect_value" => 340],
            ["id" => 993, "name" => "342", "order_connect_value" => 342],
            ["id" => 994, "name" => "344", "order_connect_value" => 344],
            ["id" => 995, "name" => "346", "order_connect_value" => 346],
            ["id" => 996, "name" => "348", "order_connect_value" => 348],
            ["id" => 997, "name" => "350", "order_connect_value" => 350],
            ["id" => 998, "name" => "352", "order_connect_value" => 352],
            ["id" => 999, "name" => "354", "order_connect_value" => 354],
            ["id" => 1000, "name" => "356", "order_connect_value" => 356],
            ["id" => 1001, "name" => "358", "order_connect_value" => 358],
            ["id" => 1002, "name" => "360", "order_connect_value" => 360],
            ["id" => 1003, "name" => "362", "order_connect_value" => 362],
            ["id" => 1004, "name" => "364", "order_connect_value" => 364],
            ["id" => 1005, "name" => "366", "order_connect_value" => 366],
            ["id" => 1006, "name" => "368", "order_connect_value" => 368],
            ["id" => 1007, "name" => "370", "order_connect_value" => 370],
            ["id" => 1008, "name" => "372", "order_connect_value" => 372],
            ["id" => 1009, "name" => "374", "order_connect_value" => 374],
            ["id" => 1010, "name" => "376", "order_connect_value" => 376],
            ["id" => 1011, "name" => "378", "order_connect_value" => 378],
            ["id" => 1012, "name" => "380", "order_connect_value" => 380],
            ["id" => 1013, "name" => "382", "order_connect_value" => 382],
            ["id" => 1014, "name" => "384", "order_connect_value" => 384],
            ["id" => 1015, "name" => "386", "order_connect_value" => 386],
            ["id" => 1016, "name" => "388", "order_connect_value" => 388],
            ["id" => 1017, "name" => "390", "order_connect_value" => 390],
            ["id" => 1018, "name" => "392", "order_connect_value" => 392],
            ["id" => 1019, "name" => "394", "order_connect_value" => 394],
            ["id" => 1020, "name" => "396", "order_connect_value" => 396],
            ["id" => 1021, "name" => "398", "order_connect_value" => 398],
            ["id" => 1022, "name" => "400", "order_connect_value" => 400]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ]
        ]
    ]
];

$dataWireOBrochureSelfcover = [
    [
        "id" => 27,
        "name" => "Production type",
        "required" => true,
        "values" => [
            [
                "id" => 863,
                "name" => "Digital-Premium",
                "order_connect_value" => "Digital-Premium"
            ],
            [
                "id" => 771,
                "name" => "Digital-Standard",
                "order_connect_value" => "Digital-Standard"
            ]
        ]
    ],
    [
        "id" => 21,
        "name" => "Final Format",
        "required" => true,
        "values" => [
            [
                "id" => 781,
                "name" => "105 x 148 mm (DIN A6 portrait)",
                "order_connect_value" => "105 x 148 mm (DIN A6 portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 148
                ]
            ],
            [
                "id" => 782,
                "name" => "148 x 210 mm (DIN A5 portrait)",
                "order_connect_value" => "148 x 210 mm (DIN A5 portrait)",
                "data" => [
                    "width" => 148,
                    "height" => 210
                ]
            ],
            [
                "id" => 785,
                "name" => "210 x 148 mm (DIN A5 landscape)",
                "order_connect_value" => "210 x 148 mm (DIN A5 landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 148
                ]
            ],
            [
                "id" => 783,
                "name" => "210 x 210 mm (S210)",
                "order_connect_value" => "210 x 210 mm (S210)",
                "data" => [
                    "width" => 210,
                    "height" => 210
                ]
            ],
            [
                "id" => 784,
                "name" => "210 x 297 mm (DIN A4 portrait)",
                "order_connect_value" => "210 x 297 mm (DIN A4 portrait)",
                "data" => [
                    "width" => 210,
                    "height" => 297
                ]
            ],
            [
                "id" => 786,
                "name" => "297 x 210 mm (DIN A4 landscape)",
                "order_connect_value" => "297 x 210 mm (DIN A4 landscape)",
                "data" => [
                    "width" => 297,
                    "height" => 210
                ]
            ],
            [
                "id" => 1053,
                "name" => "148 x 105 mm (DIN A6 landscape)",
                "order_connect_value" => "148 x 105 mm (DIN A6 landscape)",
                "data" => [
                    "width" => 148,
                    "height" => 105
                ]
            ],
            [
                "id" => 1057,
                "name" => "210 x 105 mm (US Large+ landscape)",
                "order_connect_value" => "210 x 105 mm (US Large+ landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 105
                ]
            ],
            [
                "id" => 1056,
                "name" => "170 x 240 mm (Thesis portrait)",
                "order_connect_value" => "170 x 240 mm (Thesis portrait)",
                "data" => [
                    "width" => 170,
                    "height" => 240
                ]
            ],
            [
                "id" => 1058,
                "name" => "240 x 170 mm (Thesis landscape)",
                "order_connect_value" => "240 x 170 mm (Thesis landscape)",
                "data" => [
                    "width" => 240,
                    "height" => 170
                ]
            ],
            [
                "id" => 1054,
                "name" => "148 x 148 mm (S148)",
                "order_connect_value" => "148 x 148 mm (S148)",
                "data" => [
                    "width" => 148,
                    "height" => 148
                ]
            ],
            [
                "id" => 737,
                "name" => "100 x 210 mm (US Large portrait)",
                "order_connect_value" => "100 x 210 mm (US Large portrait)",
                "data" => [
                    "width" => 100,
                    "height" => 210
                ]
            ],
            [
                "id" => 1050,
                "name" => "105 x 105 mm (S105)",
                "order_connect_value" => "105 x 105 mm (S105)",
                "data" => [
                    "width" => 105,
                    "height" => 105
                ]
            ],
            [
                "id" => 1051,
                "name" => "105 x 210 mm (US Large+ portrait)",
                "order_connect_value" => "105 x 210 mm (US Large+ portrait)",
                "data" => [
                    "width" => 105,
                    "height" => 210
                ]
            ],
            [
                "id" => 1052,
                "name" => "120 x 120 mm (S120)",
                "order_connect_value" => "120 x 120 mm (S120)",
                "data" => [
                    "width" => 120,
                    "height" => 120
                ]
            ],
            [
                "id" => 1055,
                "name" => "170 x 170 mm (S170)",
                "order_connect_value" => "170 x 170 mm (S170)",
                "data" => [
                    "width" => 170,
                    "height" => 170
                ]
            ],
            [
                "id" => 738,
                "name" => "210 x 100 mm (US Large landscape)",
                "order_connect_value" => "210 x 100 mm (US Large landscape)",
                "data" => [
                    "width" => 210,
                    "height" => 100
                ]
            ],
            [
                "id" => 1059,
                "name" => "300 x 300 mm (S300)",
                "order_connect_value" => "300 x 300 mm (S300)",
                "data" => [
                    "width" => 300,
                    "height" => 300
                ]
            ]
        ]
    ],
    [
        "id" => 29,
        "name" => "Page number of content",
        "required" => true,
        "values" => [
            ["id" => 758, "name" => "8", "order_connect_value" => 8],
            ["id" => 787, "name" => "10", "order_connect_value" => 10],
            ["id" => 759, "name" => "12", "order_connect_value" => 12],
            ["id" => 788, "name" => "14", "order_connect_value" => 14],
            ["id" => 760, "name" => "16", "order_connect_value" => 16],
            ["id" => 789, "name" => "18", "order_connect_value" => 18],
            ["id" => 761, "name" => "20", "order_connect_value" => 20],
            ["id" => 790, "name" => "22", "order_connect_value" => 22],
            ["id" => 762, "name" => "24", "order_connect_value" => 24],
            ["id" => 791, "name" => "26", "order_connect_value" => 26],
            ["id" => 763, "name" => "28", "order_connect_value" => 28],
            ["id" => 792, "name" => "30", "order_connect_value" => 30],
            ["id" => 764, "name" => "32", "order_connect_value" => 32],
            ["id" => 793, "name" => "34", "order_connect_value" => 34],
            ["id" => 765, "name" => "36", "order_connect_value" => 36],
            ["id" => 794, "name" => "38", "order_connect_value" => 38],
            ["id" => 766, "name" => "40", "order_connect_value" => 40],
            ["id" => 795, "name" => "42", "order_connect_value" => 42],
            ["id" => 767, "name" => "44", "order_connect_value" => 44],
            ["id" => 796, "name" => "46", "order_connect_value" => 46],
            ["id" => 768, "name" => "48", "order_connect_value" => 48],
            ["id" => 797, "name" => "50", "order_connect_value" => 50],
            ["id" => 769, "name" => "52", "order_connect_value" => 52],
            ["id" => 798, "name" => "54", "order_connect_value" => 54],
            ["id" => 770, "name" => "56", "order_connect_value" => 56],
            ["id" => 799, "name" => "58", "order_connect_value" => 58],
            ["id" => 800, "name" => "60", "order_connect_value" => 60],
            ["id" => 801, "name" => "62", "order_connect_value" => 62],
            ["id" => 802, "name" => "64", "order_connect_value" => 64],
            ["id" => 803, "name" => "66", "order_connect_value" => 66],
            ["id" => 804, "name" => "68", "order_connect_value" => 68],
            ["id" => 805, "name" => "70", "order_connect_value" => 70],
            ["id" => 806, "name" => "72", "order_connect_value" => 72],
            ["id" => 807, "name" => "74", "order_connect_value" => 74],
            ["id" => 808, "name" => "76", "order_connect_value" => 76],
            ["id" => 809, "name" => "78", "order_connect_value" => 78],
            ["id" => 810, "name" => "80", "order_connect_value" => 80],
            ["id" => 811, "name" => "82", "order_connect_value" => 82],
            ["id" => 812, "name" => "84", "order_connect_value" => 84],
            ["id" => 813, "name" => "86", "order_connect_value" => 86],
            ["id" => 814, "name" => "88", "order_connect_value" => 88],
            ["id" => 815, "name" => "90", "order_connect_value" => 90],
            ["id" => 816, "name" => "92", "order_connect_value" => 92],
            ["id" => 817, "name" => "94", "order_connect_value" => 94],
            ["id" => 818, "name" => "96", "order_connect_value" => 96],
            ["id" => 819, "name" => "98", "order_connect_value" => 98],
            ["id" => 820, "name" => "100", "order_connect_value" => 100],
            ["id" => 821, "name" => "102", "order_connect_value" => 102],
            ["id" => 822, "name" => "104", "order_connect_value" => 104],
            ["id" => 823, "name" => "106", "order_connect_value" => 106],
            ["id" => 824, "name" => "108", "order_connect_value" => 108],
            ["id" => 825, "name" => "110", "order_connect_value" => 110],
            ["id" => 826, "name" => "112", "order_connect_value" => 112],
            ["id" => 827, "name" => "114", "order_connect_value" => 114],
            ["id" => 828, "name" => "116", "order_connect_value" => 116],
            ["id" => 829, "name" => "118", "order_connect_value" => 118],
            ["id" => 830, "name" => "120", "order_connect_value" => 120],
            ["id" => 831, "name" => "122", "order_connect_value" => 122],
            ["id" => 832, "name" => "124", "order_connect_value" => 124],
            ["id" => 833, "name" => "126", "order_connect_value" => 126],
            ["id" => 834, "name" => "128", "order_connect_value" => 128],
            ["id" => 835, "name" => "130", "order_connect_value" => 130],
            ["id" => 836, "name" => "132", "order_connect_value" => 132],
            ["id" => 837, "name" => "134", "order_connect_value" => 134],
            ["id" => 838, "name" => "136", "order_connect_value" => 136],
            ["id" => 839, "name" => "138", "order_connect_value" => 138],
            ["id" => 840, "name" => "140", "order_connect_value" => 140],
            ["id" => 841, "name" => "142", "order_connect_value" => 142],
            ["id" => 842, "name" => "144", "order_connect_value" => 144],
            ["id" => 843, "name" => "146", "order_connect_value" => 146],
            ["id" => 844, "name" => "148", "order_connect_value" => 148],
            ["id" => 845, "name" => "150", "order_connect_value" => 150],
            ["id" => 880, "name" => "152", "order_connect_value" => 152],
            ["id" => 899, "name" => "154", "order_connect_value" => 154],
            ["id" => 900, "name" => "156", "order_connect_value" => 156],
            ["id" => 901, "name" => "158", "order_connect_value" => 158],
            ["id" => 902, "name" => "160", "order_connect_value" => 160],
            ["id" => 903, "name" => "162", "order_connect_value" => 162],
            ["id" => 904, "name" => "164", "order_connect_value" => 164],
            ["id" => 905, "name" => "166", "order_connect_value" => 166],
            ["id" => 906, "name" => "168", "order_connect_value" => 168],
            ["id" => 907, "name" => "170", "order_connect_value" => 170],
            ["id" => 908, "name" => "172", "order_connect_value" => 172],
            ["id" => 909, "name" => "174", "order_connect_value" => 174],
            ["id" => 910, "name" => "176", "order_connect_value" => 176],
            ["id" => 911, "name" => "178", "order_connect_value" => 178],
            ["id" => 912, "name" => "180", "order_connect_value" => 180],
            ["id" => 913, "name" => "182", "order_connect_value" => 182],
            ["id" => 914, "name" => "184", "order_connect_value" => 184],
            ["id" => 915, "name" => "186", "order_connect_value" => 186],
            ["id" => 916, "name" => "188", "order_connect_value" => 188],
            ["id" => 917, "name" => "190", "order_connect_value" => 190],
            ["id" => 918, "name" => "192", "order_connect_value" => 192],
            ["id" => 919, "name" => "194", "order_connect_value" => 194],
            ["id" => 920, "name" => "196", "order_connect_value" => 196],
            ["id" => 921, "name" => "198", "order_connect_value" => 198],
            ["id" => 922, "name" => "200", "order_connect_value" => 200],
            ["id" => 923, "name" => "202", "order_connect_value" => 202],
            ["id" => 924, "name" => "204", "order_connect_value" => 204],
            ["id" => 925, "name" => "206", "order_connect_value" => 206],
            ["id" => 926, "name" => "208", "order_connect_value" => 208],
            ["id" => 927, "name" => "210", "order_connect_value" => 210],
            ["id" => 928, "name" => "212", "order_connect_value" => 212],
            ["id" => 929, "name" => "214", "order_connect_value" => 214],
            ["id" => 930, "name" => "216", "order_connect_value" => 216],
            ["id" => 931, "name" => "218", "order_connect_value" => 218],
            ["id" => 932, "name" => "220", "order_connect_value" => 220],
            ["id" => 933, "name" => "222", "order_connect_value" => 222],
            ["id" => 934, "name" => "224", "order_connect_value" => 224],
            ["id" => 935, "name" => "226", "order_connect_value" => 226],
            ["id" => 936, "name" => "228", "order_connect_value" => 228],
            ["id" => 937, "name" => "230", "order_connect_value" => 230],
            ["id" => 938, "name" => "232", "order_connect_value" => 232],
            ["id" => 939, "name" => "234", "order_connect_value" => 234],
            ["id" => 940, "name" => "236", "order_connect_value" => 236],
            ["id" => 941, "name" => "238", "order_connect_value" => 238],
            ["id" => 942, "name" => "240", "order_connect_value" => 240],
            ["id" => 943, "name" => "242", "order_connect_value" => 242],
            ["id" => 944, "name" => "244", "order_connect_value" => 244],
            ["id" => 945, "name" => "246", "order_connect_value" => 246],
            ["id" => 946, "name" => "248", "order_connect_value" => 248],
            ["id" => 947, "name" => "250", "order_connect_value" => 250],
            ["id" => 948, "name" => "252", "order_connect_value" => 252],
            ["id" => 949, "name" => "254", "order_connect_value" => 254],
            ["id" => 950, "name" => "256", "order_connect_value" => 256],
            ["id" => 951, "name" => "258", "order_connect_value" => 258],
            ["id" => 952, "name" => "260", "order_connect_value" => 260],
            ["id" => 953, "name" => "262", "order_connect_value" => 262],
            ["id" => 954, "name" => "264", "order_connect_value" => 264],
            ["id" => 955, "name" => "266", "order_connect_value" => 266],
            ["id" => 956, "name" => "268", "order_connect_value" => 268],
            ["id" => 957, "name" => "270", "order_connect_value" => 270],
            ["id" => 958, "name" => "272", "order_connect_value" => 272],
            ["id" => 959, "name" => "274", "order_connect_value" => 274],
            ["id" => 960, "name" => "276", "order_connect_value" => 276],
            ["id" => 961, "name" => "278", "order_connect_value" => 278],
            ["id" => 962, "name" => "280", "order_connect_value" => 280],
            ["id" => 963, "name" => "282", "order_connect_value" => 282],
            ["id" => 964, "name" => "284", "order_connect_value" => 284],
            ["id" => 965, "name" => "286", "order_connect_value" => 286],
            ["id" => 966, "name" => "288", "order_connect_value" => 288],
            ["id" => 967, "name" => "290", "order_connect_value" => 290],
            ["id" => 968, "name" => "292", "order_connect_value" => 292],
            ["id" => 969, "name" => "294", "order_connect_value" => 294],
            ["id" => 970, "name" => "296", "order_connect_value" => 296],
            ["id" => 971, "name" => "298", "order_connect_value" => 298],
            ["id" => 972, "name" => "300", "order_connect_value" => 300],
            ["id" => 973, "name" => "302", "order_connect_value" => 302],
            ["id" => 974, "name" => "304", "order_connect_value" => 304],
            ["id" => 975, "name" => "306", "order_connect_value" => 306],
            ["id" => 976, "name" => "308", "order_connect_value" => 308],
            ["id" => 977, "name" => "310", "order_connect_value" => 310],
            ["id" => 978, "name" => "312", "order_connect_value" => 312],
            ["id" => 979, "name" => "314", "order_connect_value" => 314],
            ["id" => 980, "name" => "316", "order_connect_value" => 316],
            ["id" => 981, "name" => "318", "order_connect_value" => 318],
            ["id" => 982, "name" => "320", "order_connect_value" => 320],
            ["id" => 983, "name" => "322", "order_connect_value" => 322],
            ["id" => 984, "name" => "324", "order_connect_value" => 324],
            ["id" => 985, "name" => "326", "order_connect_value" => 326],
            ["id" => 986, "name" => "328", "order_connect_value" => 328],
            ["id" => 987, "name" => "330", "order_connect_value" => 330],
            ["id" => 988, "name" => "332", "order_connect_value" => 332],
            ["id" => 989, "name" => "334", "order_connect_value" => 334],
            ["id" => 990, "name" => "336", "order_connect_value" => 336],
            ["id" => 991, "name" => "338", "order_connect_value" => 338],
            ["id" => 992, "name" => "340", "order_connect_value" => 340],
            ["id" => 993, "name" => "342", "order_connect_value" => 342],
            ["id" => 994, "name" => "344", "order_connect_value" => 344],
            ["id" => 995, "name" => "346", "order_connect_value" => 346],
            ["id" => 996, "name" => "348", "order_connect_value" => 348],
            ["id" => 997, "name" => "350", "order_connect_value" => 350],
            ["id" => 998, "name" => "352", "order_connect_value" => 352],
            ["id" => 999, "name" => "354", "order_connect_value" => 354],
            ["id" => 1000, "name" => "356", "order_connect_value" => 356],
            ["id" => 1001, "name" => "358", "order_connect_value" => 358],
            ["id" => 1002, "name" => "360", "order_connect_value" => 360],
            ["id" => 1003, "name" => "362", "order_connect_value" => 362],
            ["id" => 1004, "name" => "364", "order_connect_value" => 364],
            ["id" => 1005, "name" => "366", "order_connect_value" => 366],
            ["id" => 1006, "name" => "368", "order_connect_value" => 368],
            ["id" => 1007, "name" => "370", "order_connect_value" => 370],
            ["id" => 1008, "name" => "372", "order_connect_value" => 372],
            ["id" => 1009, "name" => "374", "order_connect_value" => 374],
            ["id" => 1010, "name" => "376", "order_connect_value" => 376],
            ["id" => 1011, "name" => "378", "order_connect_value" => 378],
            ["id" => 1012, "name" => "380", "order_connect_value" => 380],
            ["id" => 1013, "name" => "382", "order_connect_value" => 382],
            ["id" => 1014, "name" => "384", "order_connect_value" => 384],
            ["id" => 1015, "name" => "386", "order_connect_value" => 386],
            ["id" => 1016, "name" => "388", "order_connect_value" => 388],
            ["id" => 1017, "name" => "390", "order_connect_value" => 390],
            ["id" => 1018, "name" => "392", "order_connect_value" => 392],
            ["id" => 1019, "name" => "394", "order_connect_value" => 394],
            ["id" => 1020, "name" => "396", "order_connect_value" => 396],
            ["id" => 1021, "name" => "398", "order_connect_value" => 398],
            ["id" => 1022, "name" => "400", "order_connect_value" => 400]
        ]
    ],
    [
        "id" => 25,
        "name" => "Color of Content",
        "required" => true,
        "values" => [
            [
                "id" => 847,
                "name" => "1/0c",
                "order_connect_value" => "1/0c"
            ],
            [
                "id" => 846,
                "name" => "1/1c",
                "order_connect_value" => "1/1c"
            ],
            [
                "id" => 848,
                "name" => "4/0c",
                "order_connect_value" => "4/0c"
            ],
            [
                "id" => 740,
                "name" => "4/4c",
                "order_connect_value" => "4/4c"
            ]
        ]
    ],
    [
        "id" => 23,
        "name" => "Paper of content",
        "order_connect_field" => "paper_content",
        "required" => true,
        "values" => [
            [
                "id" => 870,
                "name" => "90 g/m² coated gloss",
                "order_connect_value" => "90 g/m² coated gloss",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 68
                ]
            ],
            [
                "id" => 742,
                "name" => "115 g/m² coated gloss",
                "order_connect_value" => "115 g/m² coated gloss",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 86
                ]
            ],
            [
                "id" => 743,
                "name" => "135 g/m² coated gloss",
                "order_connect_value" => "135 g/m² coated gloss",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 871,
                "name" => "150 g/m² coated gloss",
                "order_connect_value" => "150 g/m² coated gloss",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 110
                ]
            ],
            [
                "id" => 744,
                "name" => "170 g/m² coated gloss",
                "order_connect_value" => "170 g/m² coated gloss",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 126
                ]
            ],
            [
                "id" => 872,
                "name" => "200 g/m² coated gloss",
                "order_connect_value" => "200 g/m² coated gloss",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 148
                ]
            ],
            [
                "id" => 745,
                "name" => "250 g/m² coated gloss",
                "order_connect_value" => "250 g/m² coated gloss",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 187
                ]
            ],
            [
                "id" => 746,
                "name" => "300 g/m² coated gloss",
                "order_connect_value" => "300 g/m² coated gloss",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 234
                ]
            ],
            [
                "id" => 877,
                "name" => "90 g/m² coated matt",
                "order_connect_value" => "90 g/m² coated matt",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 80
                ]
            ],
            [
                "id" => 747,
                "name" => "115 g/m² coated matt",
                "order_connect_value" => "115 g/m² coated matt",
                "data" => [
                    "grammage" => 115,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 748,
                "name" => "135 g/m² coated matt",
                "order_connect_value" => "135 g/m² coated matt",
                "data" => [
                    "grammage" => 135,
                    "thickness" => 115
                ]
            ],
            [
                "id" => 878,
                "name" => "150 g/m² coated matt",
                "order_connect_value" => "150 g/m² coated matt",
                "data" => [
                    "grammage" => 150,
                    "thickness" => 131
                ]
            ],
            [
                "id" => 749,
                "name" => "170 g/m² coated matt",
                "order_connect_value" => "170 g/m² coated matt",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 879,
                "name" => "200 g/m² coated matt",
                "order_connect_value" => "200 g/m² coated matt",
                "data" => [
                    "grammage" => 200,
                    "thickness" => 181
                ]
            ],
            [
                "id" => 750,
                "name" => "250 g/m² coated matt",
                "order_connect_value" => "250 g/m² coated matt",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 239
                ]
            ],
            [
                "id" => 751,
                "name" => "300 g/m² coated matt",
                "order_connect_value" => "300 g/m² coated matt",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 299
                ]
            ],
            [
                "id" => 881,
                "name" => "90 g/m² Bio Top 3® natural",
                "order_connect_value" => "90 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 117
                ]
            ],
            [
                "id" => 882,
                "name" => "120 g/m² Bio Top 3® natural",
                "order_connect_value" => "120 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 153
                ]
            ],
            [
                "id" => 884,
                "name" => "160 g/m² Bio Top 3® natural",
                "order_connect_value" => "160 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 160,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 885,
                "name" => "250 g/m² Bio Top 3® natural",
                "order_connect_value" => "250 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 307
                ]
            ],
            [
                "id" => 886,
                "name" => "300 g/m² Bio Top 3® natural",
                "order_connect_value" => "300 g/m² Bio Top 3® natural",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 388
                ]
            ],
            [
                "id" => 752,
                "name" => "80 g/m² uncoated white",
                "order_connect_value" => "80 g/m² uncoated white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 100
                ]
            ],
            [
                "id" => 753,
                "name" => "90 g/m² uncoated white",
                "order_connect_value" => "90 g/m² uncoated white",
                "data" => [
                    "grammage" => 90,
                    "thickness" => 113
                ]
            ],
            [
                "id" => 873,
                "name" => "100 g/m² uncoated white",
                "order_connect_value" => "100 g/m² uncoated white",
                "data" => [
                    "grammage" => 100,
                    "thickness" => 123
                ]
            ],
            [
                "id" => 754,
                "name" => "120 g/m² uncoated white",
                "order_connect_value" => "120 g/m² uncoated white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 143
                ]
            ],
            [
                "id" => 874,
                "name" => "140 g/m² uncoated white",
                "order_connect_value" => "140 g/m² uncoated white",
                "data" => [
                    "grammage" => 140,
                    "thickness" => 161
                ]
            ],
            [
                "id" => 875,
                "name" => "170 g/m² uncoated white",
                "order_connect_value" => "170 g/m² uncoated white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 189
                ]
            ],
            [
                "id" => 876,
                "name" => "190 g/m² uncoated white",
                "order_connect_value" => "190 g/m² uncoated white",
                "data" => [
                    "grammage" => 190,
                    "thickness" => 209
                ]
            ],
            [
                "id" => 756,
                "name" => "250 g/m² uncoated white",
                "order_connect_value" => "250 g/m² uncoated white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 274
                ]
            ],
            [
                "id" => 757,
                "name" => "300 g/m² uncoated white",
                "order_connect_value" => "300 g/m² uncoated white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 329
                ]
            ],
            [
                "id" => 883,
                "name" => "80 g/m² uncoated recycled white",
                "order_connect_value" => "80 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 80,
                    "thickness" => 96
                ]
            ],
            [
                "id" => 887,
                "name" => "120 g/m² uncoated recycled white",
                "order_connect_value" => "120 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 120,
                    "thickness" => 144
                ]
            ],
            [
                "id" => 888,
                "name" => "170 g/m² uncoated recycled white",
                "order_connect_value" => "170 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 170,
                    "thickness" => 204
                ]
            ],
            [
                "id" => 889,
                "name" => "250 g/m² uncoated recycled white",
                "order_connect_value" => "250 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 300
                ]
            ],
            [
                "id" => 890,
                "name" => "300 g/m² uncoated recycled white",
                "order_connect_value" => "300 g/m² uncoated recycled white",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 330
                ]
            ],
            [
                "id" => 1028,
                "name" => "350 g/m² coated gloss",
                "order_connect_value" => "350 g/m² coated gloss",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 280
                ]
            ],
            [
                "id" => 1029,
                "name" => "350 g/m² coated matt",
                "order_connect_value" => "350 g/m² coated matt",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 358
                ]
            ],
            [
                "id" => 1030,
                "name" => "295 g/m² Paperwise Natural",
                "order_connect_value" => "295 g/m² Paperwise Natural",
                "data" => [
                    "grammage" => 295,
                    "thickness" => 460
                ]
            ],
            [
                "id" => 1102,
                "name" => "250 g/m² Multicard 2S",
                "order_connect_value" => "250 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 250,
                    "thickness" => 272
                ]
            ],
            [
                "id" => 1103,
                "name" => "300 g/m² Multicard 2S",
                "order_connect_value" => "300 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 300,
                    "thickness" => 345
                ]
            ],
            [
                "id" => 1104,
                "name" => "350 g/m² Multicard 2S",
                "order_connect_value" => "350 g/m² Multicard 2S",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 406
                ]
            ],
            [
                "id" => 1086,
                "name" => "350 g/m² uncoated white",
                "order_connect_value" => "350 g/m² uncoated white",
                "data" => [
                    "grammage" => 350,
                    "thickness" => 380
                ]
            ]
        ]
    ],
    [
        "id" => 31,
        "name" => "Wire-O Binding",
        "required" => true,
        "values" => [
            [
                "id" => 778,
                "name" => "Wire-O binding, binding left, colour black",
                "order_connect_value" => "Wire-O binding, binding left, colour black"
            ],
            [
                "id" => 779,
                "name" => "Wire-O binding, binding left, colour silver",
                "order_connect_value" => "Wire-O binding, binding left, colour silver"
            ],
            [
                "id" => 780,
                "name" => "Wire-O binding, binding left, colour white",
                "order_connect_value" => "Wire-O binding, binding left, colour white"
            ],
            [
                "id" => 1124,
                "name" => "Wire-O binding, binding top, colour black",
                "order_connect_value" => "Wire-O binding, binding top, colour black"
            ],
            [
                "id" => 1125,
                "name" => "Wire-O binding, binding top, colour silver",
                "order_connect_value" => "Wire-O binding, binding top, colour silver"
            ],
            [
                "id" => 1126,
                "name" => "Wire-O binding, binding top, colour white",
                "order_connect_value" => "Wire-O binding, binding top, colour white"
            ]
        ]
    ],
    [
        "id" => 33,
        "name" => "Cover of Wire-O Front",
        "required" => false,
        "values" => [
            [
                "id" => 1082,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1083,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ]
        ]
    ],
    [
        "id" => 48,
        "name" => "Cover of Wire-O Back",
        "required" => false,
        "values" => [
            [
                "id" => 1084,
                "name" => "270 g/m² transparant PVC (glossy)",
                "order_connect_value" => "270 g/m² transparant PVC (glossy)"
            ],
            [
                "id" => 1085,
                "name" => "255 g/m² transparant PP (matt)",
                "order_connect_value" => "255 g/m² transparant PP (matt)"
            ],
            [
                "id" => 1088,
                "name" => "400 g/m² greyboard",
                "order_connect_value" => "400 g/m² greyboard"
            ],
            [
                "id" => 1089,
                "name" => "600 g/m² greyboard",
                "order_connect_value" => "600 g/m² greyboard"
            ]
        ]
    ],
    [
        "id" => 50,
        "name" => "Rounded corners",
        "required" => false,
        "values" => [
            [
                "id" => 1109,
                "name" => "2 rounded corners on the open side - 10 mm radius\r\n",
                "additional_production_days" => 2,
                "order_connect_value" => "2 rounded corners on the open side - 10 mm radius\r\n"
            ],
            [
                "id" => 1110,
                "name" => "2 rounded corners on the open side - 7 mm radius\r\n",
                "additional_production_days" => 2,
                "order_connect_value" => "2 rounded corners on the open side - 7 mm radius\r\n"
            ],
            [
                "id" => 1106,
                "name" => "4 rounded corners 10 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 10 mm radius\r\n"
            ],
            [
                "id" => 1108,
                "name" => "4 rounded corners 7 mm radius\r\n",
                "additional_production_days" => 1,
                "order_connect_value" => "4 rounded corners 7 mm radius\r\n"
            ]
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ctrl P Configurations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f8f8;
        }

        header,
        footer {
            background: #222;
            color: #fff;
            padding: 1em;
            text-align: center;
        }

        main {
            padding: 2em;
        }

        h1 {
            margin-top: 0;
        }

        section {
            background: #fff;
            margin-bottom: 2em;
            padding: 1em;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        ul {
            padding-left: 1.5em;
        }

        li {
            margin-bottom: 0.5em;
        }
    </style>
</head>

<body>
    <header>
        <h1>Ctrl P Configurations</h1>
    </header>
    <div style="display: flex; gap: 2em; align-items: flex-start; max-width: 1200px; margin: 0 auto;">
        <aside style="flex: 0 0 250px; background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); padding: 1em; margin-top: 2em;">
            <h2 style="margin-top:0;">Products</h2>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="margin-bottom: 1em;">
                    <a href="#bookmarks" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('bookmarksForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Bookmarks</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#book-softcover-glued" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('bookSoftcoverGluedForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Book Softcover Glued</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#card-set" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('cardSetForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Card Set</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#flyer" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('flyerForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Flyer</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#folder" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('folderForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Folder</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#laminated-wire-o-brochure" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('laminatedWireOBrochureForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Laminated Wire O Brochure</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#notebook-wire-o" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('notebookWireOForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Notebook Wire O</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#printed-binder-filler" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('printedBinderFillerForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Printed Binder Filler</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#saddle-stitched-brochure" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('saddleStitchedBrochureForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Saddle Stitched Brochure</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#saddle-stitched-brochure-selfcover" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('saddleStitchedBrochureSelfcoverForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Saddle Stitched Brochure Selfcover</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#wire-o-brochure" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('wireOBrochureForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Wire O Brochure</a>
                </li>
                <li style="margin-bottom: 1em;">
                    <a href="#wire-o-brochure-selfcover" style="display:block; padding:10px 16px; border-radius:6px; background:#f4f4f4; color:#222; text-decoration:none; font-weight:500; transition:background 0.2s;" onclick="showForm('wireOBrochureSelfcoverForm'); return false;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f4f4f4'">Wire O Brochure Selfcover</a>
                </li>
            </ul>
        </aside>
        <div style="flex: 1 1 0; min-width: 0;">
            <main>
                <!-- Bookmarks form section -->
                <form id="bookmarksForm" style="margin-bottom:3em; display:block;">
                    <h2 id="bookmarks">Bookmarks Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="bookmarks_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="bookmarks_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataBookmarks as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating', 'Drilling holes', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateBookmarksBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Book Softcover Glued form section -->
                <form id="bookSoftcoverGluedForm" style="margin-bottom:3em; display:none;">
                    <h2 id="book-softcover-glued">Book Softcover Glued Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="bookSoftcoverGlued_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="bookSoftcoverGlued_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataBookSoftcoverGlued as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Cover'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateBookSoftcoverGluedBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Card Set form section -->
                <form id="cardSetForm" style="margin-bottom:3em; display:none;">
                    <h2 id="card-set">Card Set Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="cardSet_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="cardSet_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataCardSet as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Content', 'Drilling holes', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateCardSetBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Flyer form section -->
                <form id="flyerForm" style="margin-bottom:3em; display:none;">
                    <h2 id="flyer">Flyer Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="flyer_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="flyer_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataFlyer as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating', 'Drilling holes', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateFlyerBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Folder form section -->
                <form id="folderForm" style="margin-bottom:3em; display:none;">
                    <h2 id="folder">Folder Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="folder_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="folder_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataFolder as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Content', 'Plano delivery'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateFolderBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Laminated Wire O Brochure form section -->
                <form id="laminatedWireOBrochureForm" style="margin-bottom:3em; display:none;">
                    <h2 id="laminated-wire-o-brochure">Laminated Wire O Brochure Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="laminatedWireOBrochure_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="laminatedWireOBrochure_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataLaminatedWireOBrochure as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Cover of Wire-O Front', 'Cover of Wire-O Back', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateLaminatedWireOBrochureBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Notebook Wire O form section -->
                <form id="notebookWireOForm" style="margin-bottom:3em; display:none;">
                    <h2 id="notebook-wire-o">Notebook Wire O Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="notebookWireO_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="notebookWireO_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataNotebookWireO as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Front'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateNotebookWireOBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Printed Binder Filler form section -->
                <form id="printedBinderFillerForm" style="margin-bottom:3em; display:none;">
                    <h2 id="printed-binder-filler">Printed Binder Filler Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="printedBinderFiller_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="printedBinderFiller_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataPrintedBinderFiller as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Content', 'Drilling holes', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generatePrintedBinderFillerBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Saddle Stitched Brochure form section -->
                <form id="saddleStitchedBrochureForm" style="margin-bottom:3em; display:none;">
                    <h2 id="saddle-stitched-brochure">Saddle Stitched Brochure Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="saddleStitchedBrochure_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="saddleStitchedBrochure_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataSaddleStitchedBrochure as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Cover'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateSaddleStitchedBrochureBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Saddle Stitched Brochure Selfcover form section -->
                <form id="saddleStitchedBrochureSelfcoverForm" style="margin-bottom:3em; display:none;">
                    <h2 id="saddle-stitched-brochure-selfcover">Saddle Stitched Brochure Selfcover Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="saddleStitchedBrochureSelfcover_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="saddleStitchedBrochureSelfcover_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataSaddleStitchedBrochureSelfcover as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Laminating of Cover'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateSaddleStitchedBrochureSelfcoverBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Wire O Brochure form section -->
                <form id="wireOBrochureForm" style="margin-bottom:3em; display:none;">
                    <h2 id="wire-o-brochure">Wire O Brochure Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="wireOBrochure_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="wireOBrochure_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataWireOBrochure as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Cover of Wire-O Front', 'Cover of Wire-O Back', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateWireOBrochureBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <!-- Wire O Brochure Selfcover form section -->
                <form id="wireOBrochureSelfcoverForm" style="margin-bottom:3em; display:none;">
                    <h2 id="wire-o-brochure-selfcover">Wire O Brochure Selfcover Configuration</h2>
                    <div style="margin-bottom: 2em;">
                        <label for="wireOBrochureSelfcover_quantity" style="display:block; font-weight:bold; margin-bottom:0.5em;">Quantity</label>
                        <input type="number" id="wireOBrochureSelfcover_quantity" name="quantity" min="1" value="100" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ccc; background:#f4f4f4; color:#222; font-size:1em;">
                    </div>
                    <?php foreach ($dataWireOBrochureSelfcover as $section) : ?>
                        <section>
                            <h2><?= htmlspecialchars($section['name']) ?></h2>
                            <?php if (!empty($section['values'])) : ?>
                                <select name="<?= htmlspecialchars($section['id']) ?>" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; background: #f4f4f4; color: #222; font-size: 1em; margin-bottom: 1em;">
                                    <?php
                                    if (in_array($section['name'], ['Cover of Wire-O Front', 'Cover of Wire-O Back', 'Rounded corners'])) {
                                        echo '<option value="">None</option>';
                                    }
                                    ?>
                                    <?php foreach ($section['values'] as $value) : ?>
                                        <option value="<?= htmlspecialchars($value['id']) ?>" style="padding: 8px; background: #fff; color: #222;">
                                            <?= htmlspecialchars($value['name']) ?>
                                            <?php
                                            if (isset($value['data'])) {
                                                $details = [];
                                                foreach ($value['data'] as $k => $v) {
                                                    $details[] = htmlspecialchars($k) . ': ' . htmlspecialchars($v);
                                                }
                                                echo ' (' . implode(', ', $details) . ')';
                                            }
                                            ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                    <button type="button" id="generateWireOBrochureSelfcoverBtn" style="padding: 10px 20px; font-size: 1em; border-radius: 4px; border: none; background: #222; color: #fff; cursor: pointer;">Get Price</button>
                </form>
                <script>
                    function showForm(formId) {
                        var forms = document.querySelectorAll('form');
                        forms.forEach(function(form) {
                            form.style.display = (form.id === formId) ? 'block' : 'none';
                        });
                    }
                    /* Generate bookmarks button click event */
                    document.getElementById('generateBookmarksBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('bookmarksForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('bookmarks_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = encodeURI(params.join('&'));
                        var json = {
                            "data": {
                                "total_price": 17.36,
                                "production_time_surcharge": 0,
                                "shipping_price": 8.95,
                                "price_per_piece": 0.173632,
                                "production_days": 3,
                                "shipping_days": 2,
                                "total_delivery_days": 5,
                                "content_thickness": 0.2,
                                "spine_width": null,
                                "weight": 529,
                                "data_sheet_url": "https:\/\/ctrlp.smart-bi.portavice.de\/products\/17\/data-sheet",
                                "updated_at": "2026-03-06T14:08:07.000000Z"
                            }
                        };
                        document.getElementById('popup').querySelector('.config-summary').textContent = JSON.stringify(json, null, 2);
                        /*fetch("https://ctrlp.smart-bi.portavice.de/api/products/Bookmarks/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });*/
                    };
                    /* Generate book softcover glued button click event */
                    document.getElementById('generateBookSoftcoverGluedBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('bookSoftcoverGluedForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('bookSoftcoverGlued_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/BookSoftcoverGlued/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate card set button click event */
                    document.getElementById('generateCardSetBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('cardSetForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('cardSet_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/CardSet/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate flyer button click event */
                    document.getElementById('generateFlyerBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('flyerForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('flyer_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/Flyer/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    //"User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate folder button click event */
                    document.getElementById('generateFolderBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('folderForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('folder_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/Folder/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate laminated wire o brochure button click event */
                    document.getElementById('generateLaminatedWireOBrochureBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('laminatedWireOBrochureForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('laminatedWireOBrochure_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/LaminatedWireOBrochure/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate notebook wire o button click event */
                    document.getElementById('generateNotebookWireOBtn').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('notebookWireOForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('notebookWireO_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/NotebookWireO/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate printed binder filler button click event */
                    document.getElementById('printedBinderFillerForm').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('printedBinderFillerForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('printedBinderFiller_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/PrintedBinderFiller/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                    /* Generate saddle stitched brochure button click event */
                    document.getElementById('saddleStitchedBrochureForm').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('saddleStitchedBrochureForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('saddleStitchedBrochure_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/SaddleStitchedBrochure/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };

                    /* Generate saddle stitched brochure selfcover button click event */
                    document.getElementById('saddleStitchedBrochureSelfcoverForm').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('saddleStitchedBrochureSelfcoverForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('saddleStitchedBrochureSelfcover_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/SaddleStitchedBrochureSelfcover/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };

                    /* Generate wire o brochure button click event */
                    document.getElementById('wireOBrochureForm').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('wireOBrochureForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('wireOBrochure_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/WireOBrochure/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };

                    /* Generate wire o brochure selfcover button click event */
                    document.getElementById('wireOBrochureSelfcoverForm').onclick = function() {
                        document.getElementById('popup').style.display = 'block';
                        var form = document.getElementById('wireOBrochureSelfcoverForm');
                        var selects = form.querySelectorAll('select');
                        var summary = {};
                        selects.forEach(function(select) {
                            summary[select.name] = select.value;
                        });
                        var params = [];
                        params.push('amount=' + encodeURIComponent(document.getElementById('wireOBrochureSelfcover_quantity').value));
                        params.push('delivery_term_id=1');
                        params.push('delivery_country_code=BE');
                        params.push('production_time_id=1');
                        Object.keys(summary).forEach(function(key) {
                            if (summary[key]) {
                                params.push('product_property_value_id[' + encodeURIComponent(key) + ']=' + encodeURIComponent(summary[key]));
                            }
                        });
                        var curlParams = params.join('&');
                        fetch("https://ctrlp.smart-bi.portavice.de/api/products/WireOBrochureSelfcover/price?" + curlParams, {
                                method: "GET",
                                headers: {
                                    "Authorization": "Bearer 6|WfPVVBaAa1aSaNtYJh80KTyV3pOFhmdBd0YhXax3bd445bca",
                                    "User-Agent": "insomnia/11.6.2"
                                }
                            })
                            .then(response => response.text())
                            .then(result => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = result;
                            })
                            .catch(error => {
                                document.getElementById('popup').querySelector('.config-summary').textContent = error;
                            });
                    };
                </script>
                <div id="popup" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.3); z-index:9999;">
                    <div style="background:#fff; padding:2em; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.2); max-width:400px; margin:10vh auto; position:relative;">
                        <span id="closePopup" style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:1.5em;">&times;</span>
                        <h2>Flyer configuration generated!</h2>
                        <p>Your selections have been processed.</p>
                        <div style="margin-top: 1em; padding: 1em; background: #f4f4f4; border-radius: 4px; color: #222;">
                            <strong>Flyer configuration summary (IDs):</strong>
                            <pre class="config-summary" style="background:#fff; padding:1em; border-radius:4px; margin-top:1em;"></pre>
                        </div>
                    </div>
                </div>
                <script>
                    document.getElementById('closePopup').onclick = function() {
                        document.getElementById('popup').style.display = 'none';
                    };
                    // Optional: close popup when clicking outside the box
                    document.getElementById('popup').onclick = function(e) {
                        if (e.target === this) this.style.display = 'none';
                    };
                </script>
            </main>
            <footer>
                &copy; <?= date('Y') ?> Flyer Configurations Service
            </footer>
</body>

</html>