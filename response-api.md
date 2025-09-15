GET: 127.0.0.1:8001/api/warehouses
Response: 
{"current_page":1,"data":[{"id":1,"company_id":1,"name":"WAREHOUSE","location":"Fresno, CA, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:28.000000Z","status":"","company":{"id":1,"name":"OneHub Mother Company","type":"mother","address":null,"gst_number":null,"contact_person":null,"email":null,"phone":null,"bank_name":null,"bank_account_number":null,"bank_ifsc_code":null,"bank_branch":null,"status":"active","created_at":"2025-06-16T20:30:51.000000Z","updated_at":"2025-06-16T20:30:51.000000Z"}},{"id":2,"company_id":1,"name":"Texas Solar Hub","location":"Austin, TX, US","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:12.000000Z","status":"","company":{"id":1,"name":"OneHub Mother Company","type":"mother","address":null,"gst_number":null,"contact_person":null,"email":null,"phone":null,"bank_name":null,"bank_account_number":null,"bank_ifsc_code":null,"bank_branch":null,"status":"active","created_at":"2025-06-16T20:30:51.000000Z","updated_at":"2025-06-16T20:30:51.000000Z"}},{"id":3,"company_id":4,"name":"East Coast Solar Dept","location":"Newark, NJ, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-11T16:21:12.000000Z","status":"","company":{"id":4,"name":"A2Z SOLAR","type":"franchise","address":"Vidyaranya pura, Mysore","gst_number":"GSTAPEX123456","contact_person":"Harish","email":"conctact@solarbee.in","phone":"80157693311","bank_name":"HDFC Bank","bank_account_number":"9876543210","bank_ifsc_code":"HDFB0001234","bank_branch":"Mysore","status":"active","created_at":"2025-07-07T18:21:53.000000Z","updated_at":"2025-07-07T18:21:53.000000Z"}},{"id":64,"company_id":2,"name":"HR Warehouse","location":"BNG","created_by":1,"created_at":"2025-07-19T18:42:06.000000Z","updated_at":"2025-07-19T19:39:07.000000Z","status":"active","company":{"id":2,"name":"Solaris Franchise TX","type":"franchise","address":null,"gst_number":null,"contact_person":null,"email":null,"phone":null,"bank_name":null,"bank_account_number":null,"bank_ifsc_code":null,"bank_branch":null,"status":"active","created_at":"2025-06-16T20:30:51.000000Z","updated_at":"2025-06-16T20:30:51.000000Z"}},{"id":66,"company_id":1,"name":"HieWareHouse","location":"Udupi, karnataka","created_by":1,"created_at":"2025-07-21T20:01:36.000000Z","updated_at":"2025-07-21T21:03:52.000000Z","status":"active","company":{"id":1,"name":"OneHub Mother Company","type":"mother","address":null,"gst_number":null,"contact_person":null,"email":null,"phone":null,"bank_name":null,"bank_account_number":null,"bank_ifsc_code":null,"bank_branch":null,"status":"active","created_at":"2025-06-16T20:30:51.000000Z","updated_at":"2025-06-16T20:30:51.000000Z"}},{"id":68,"company_id":3,"name":"shri krapa","location":"aroor, meladpu","created_by":1,"created_at":"2025-07-23T11:16:02.000000Z","updated_at":"2025-07-23T11:16:02.000000Z","status":"active","company":{"id":3,"name":"GreenEnergy Independent Solutions","type":"independent","address":null,"gst_number":null,"contact_person":null,"email":null,"phone":null,"bank_name":null,"bank_account_number":null,"bank_ifsc_code":null,"bank_branch":null,"status":"active","created_at":"2025-06-16T20:30:51.000000Z","updated_at":"2025-06-16T20:30:51.000000Z"}}],"first_page_url":"http://127.0.0.1:8001/api/warehouses?page=1","from":1,"last_page":1,"last_page_url":"http://127.0.0.1:8001/api/warehouses?page=1","links":[{"url":null,"label":"&laquo; Previous","active":false},{"url":"http://127.0.0.1:8001/api/warehouses?page=1","label":"1","active":true},{"url":null,"label":"Next &raquo;","active":false}],"next_page_url":null,"path":"http://127.0.0.1:8001/api/warehouses","per_page":15,"prev_page_url":null,"to":6,"total":6}


GET: 127.0.0.1:8001/api/products

{"current_page":1,"data":[{"id":1,"category_id":1,"name":"Ware1","brand":"SunPower","model":"Maxeon 5","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:34:50.000000Z","category":{"id":1,"name":"Solar Panels"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":1,"product_id":1,"attribute_id":1,"value":"450","category_attribute":{"id":1,"name":"Wattage","input_type":"number"}},{"id":2,"product_id":1,"attribute_id":2,"value":"Monocrystalline","category_attribute":{"id":2,"name":"Panel Type","input_type":"dropdown"}},{"id":3,"product_id":1,"attribute_id":3,"value":"22.8","category_attribute":{"id":3,"name":"Efficiency (%)","input_type":"number"}},{"id":4,"product_id":1,"attribute_id":4,"value":"1812 x 1016 x 40","category_attribute":{"id":4,"name":"Dimensions (mm)","input_type":"text"}}]},{"id":2,"category_id":1,"name":"Poly Panel 330W","brand":"Canadian Solar","model":"CS3K-330P","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":1,"name":"Solar Panels"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":5,"product_id":2,"attribute_id":1,"value":"330","category_attribute":{"id":1,"name":"Wattage","input_type":"number"}},{"id":6,"product_id":2,"attribute_id":2,"value":"Polycrystalline","category_attribute":{"id":2,"name":"Panel Type","input_type":"dropdown"}},{"id":7,"product_id":2,"attribute_id":3,"value":"19.8","category_attribute":{"id":3,"name":"Efficiency (%)","input_type":"number"}},{"id":8,"product_id":2,"attribute_id":4,"value":"1675 x 992 x 35","category_attribute":{"id":4,"name":"Dimensions (mm)","input_type":"text"}}]},{"id":3,"category_id":2,"name":"String Inverter 5kW","brand":"SMA","model":"Sunny Boy 5.0","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":2,"name":"Inverters"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":9,"product_id":3,"attribute_id":5,"value":"5000","category_attribute":{"id":5,"name":"Power Output (W)","input_type":"number"}},{"id":10,"product_id":3,"attribute_id":6,"value":"String","category_attribute":{"id":6,"name":"Inverter Type","input_type":"dropdown"}},{"id":11,"product_id":3,"attribute_id":7,"value":"10","category_attribute":{"id":7,"name":"Warranty (Years)","input_type":"text"}}]},{"id":4,"category_id":2,"name":"Microinverter IQ7+","brand":"Enphase","model":"IQ7PLUS-72-2-US","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":2,"name":"Inverters"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":12,"product_id":4,"attribute_id":5,"value":"290","category_attribute":{"id":5,"name":"Power Output (W)","input_type":"number"}},{"id":13,"product_id":4,"attribute_id":6,"value":"Micro","category_attribute":{"id":6,"name":"Inverter Type","input_type":"dropdown"}},{"id":14,"product_id":4,"attribute_id":7,"value":"25","category_attribute":{"id":7,"name":"Warranty (Years)","input_type":"text"}}]},{"id":5,"category_id":3,"name":"Lithium Battery 10kWh","brand":"LG Chem","model":"RESU10H Prime","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":3,"name":"Batteries"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":15,"product_id":5,"attribute_id":8,"value":"9.6","category_attribute":{"id":8,"name":"Capacity (kWh)","input_type":"number"}},{"id":16,"product_id":5,"attribute_id":9,"value":"400","category_attribute":{"id":9,"name":"Nominal Voltage (V)","input_type":"number"}},{"id":17,"product_id":5,"attribute_id":10,"value":"Lithium-ion","category_attribute":{"id":10,"name":"Chemistry","input_type":"dropdown"}}]},{"id":6,"category_id":4,"name":"Rooftop Mounting Kit - Aluminum","brand":"IronRidge","model":"XR100 Rail System","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":4,"name":"Mounting Systems"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":18,"product_id":6,"attribute_id":11,"value":"Aluminum","category_attribute":{"id":11,"name":"Material","input_type":"dropdown"}},{"id":19,"product_id":6,"attribute_id":12,"value":"Rooftop","category_attribute":{"id":12,"name":"Mounting Type","input_type":"dropdown"}}]},{"id":7,"category_id":4,"name":"Ground Mount System - Steel","brand":"Unirac","model":"Ground Fixed Tilt (GFT)","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z","category":{"id":4,"name":"Mounting Systems"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":20,"product_id":7,"attribute_id":11,"value":"Steel","category_attribute":{"id":11,"name":"Material","input_type":"dropdown"}},{"id":21,"product_id":7,"attribute_id":12,"value":"Ground-mount","category_attribute":{"id":12,"name":"Mounting Type","input_type":"dropdown"}}]},{"id":8,"category_id":1,"name":"550W UTL BI Panel","brand":"UTL","model":null,"created_by":1,"created_at":"2025-07-19T18:26:35.000000Z","updated_at":"2025-07-19T18:26:35.000000Z","category":{"id":1,"name":"Solar Panels"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[]},{"id":9,"category_id":1,"name":"SunPower MaxGen 550W","brand":"SunPower","model":"SPR-MAX5-550","created_by":1,"created_at":"2025-07-31T08:41:53.000000Z","updated_at":"2025-07-31T08:41:53.000000Z","category":{"id":1,"name":"Solar Panels"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":22,"product_id":9,"attribute_id":1,"value":"550","category_attribute":{"id":1,"name":"Wattage","input_type":"number"}},{"id":23,"product_id":9,"attribute_id":2,"value":"SP-MAX5-{SERIAL}","category_attribute":{"id":2,"name":"Panel Type","input_type":"dropdown"}}]},{"id":10,"category_id":29,"name":"SunPower MaxGen 550W","brand":"SunPower","model":"SPR-MAX5-550","created_by":1,"created_at":"2025-07-31T08:50:19.000000Z","updated_at":"2025-07-31T08:50:19.000000Z","category":{"id":29,"name":"Panels123"},"creator":{"id":1,"name":"Super Administrator"},"product_attributes":[{"id":24,"product_id":10,"attribute_id":15,"value":"550","category_attribute":{"id":15,"name":"Wattage","input_type":"number"}},{"id":25,"product_id":10,"attribute_id":16,"value":"SP-MAX5-{SERIAL}","category_attribute":{"id":16,"name":"Serial Format","input_type":"text"}}]}],"first_page_url":"http:\/\/127.0.0.1:8001\/api\/products?page=1","from":1,"last_page":1,"last_page_url":"http:\/\/127.0.0.1:8001\/api\/products?page=1","links":[{"url":null,"label":"&laquo; Previous","active":false},{"url":"http:\/\/127.0.0.1:8001\/api\/products?page=1","label":"1","active":true},{"url":null,"label":"Next &raquo;","active":false}],"next_page_url":null,"path":"http:\/\/127.0.0.1:8001\/api\/products","per_page":15,"prev_page_url":null,"to":10,"total":10}

GET: 127.0.0.1:8001/api/categories

Response:

{"current_page":1,"data":[{"id":1,"name":"Solar Panels","description":"Photovoltaic modules to convert sunlight into electricity.","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:33:18.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":1,"category_id":1,"name":"Wattage","input_type":"number","created_at":"2025-06-16T14:08:44.000000Z"},{"id":2,"category_id":1,"name":"Panel Type","input_type":"dropdown","created_at":"2025-06-16T14:08:44.000000Z"},{"id":3,"category_id":1,"name":"Efficiency (%)","input_type":"number","created_at":"2025-06-16T14:08:44.000000Z"},{"id":4,"category_id":1,"name":"Dimensions (mm)","input_type":"text","created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":2,"name":"Inverters","description":"Devices to convert DC power from solar panels to AC power.","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:33:18.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":5,"category_id":2,"name":"Power Output (W)","input_type":"number","created_at":"2025-06-16T14:08:44.000000Z"},{"id":6,"category_id":2,"name":"Inverter Type","input_type":"dropdown","created_at":"2025-06-16T14:08:44.000000Z"},{"id":7,"category_id":2,"name":"Warranty (Years)","input_type":"text","created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":3,"name":"Batteries","description":"Energy storage solutions for solar power systems.","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-22T19:11:14.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":8,"category_id":3,"name":"Capacity (kWh)","input_type":"number","created_at":"2025-06-16T14:08:44.000000Z"},{"id":9,"category_id":3,"name":"Nominal Voltage (V)","input_type":"number","created_at":"2025-06-16T14:08:44.000000Z"},{"id":10,"category_id":3,"name":"Chemistry","input_type":"dropdown","created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":4,"name":"Mounting Systems","description":"Structures for installing solar panels on roofs or ground.","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:33:18.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":11,"category_id":4,"name":"Material","input_type":"dropdown","created_at":"2025-06-16T14:08:44.000000Z"},{"id":12,"category_id":4,"name":"Mounting Type","input_type":"dropdown","created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":25,"name":"TEST02","description":"TESTING LIVE API","created_by":1,"created_at":"2025-07-23T11:06:05.000000Z","updated_at":"2025-07-23T11:06:05.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[]},{"id":26,"name":"TEST01","description":"TESTING LOCAL API","created_by":1,"created_at":"2025-07-23T10:04:01.000000Z","updated_at":"2025-07-23T10:04:01.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[]},{"id":27,"name":"TESTl","description":"TESTING LOCAL API","created_by":1,"created_at":"2025-07-23T10:08:48.000000Z","updated_at":"2025-07-23T10:08:48.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":13,"category_id":27,"name":"Test","input_type":"text","created_at":"2025-07-23T10:08:48.000000Z"}]},{"id":28,"name":"TEST","description":"TESTING LOCAL API","created_by":1,"created_at":"2025-07-23T10:08:59.000000Z","updated_at":"2025-07-23T10:08:59.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":14,"category_id":28,"name":"Test","input_type":"text","created_at":"2025-07-23T10:08:59.000000Z"}]},{"id":29,"name":"Panels123","description":"High-efficiency solar panels","created_by":1,"created_at":"2025-07-31T08:39:30.000000Z","updated_at":"2025-07-31T08:39:30.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":15,"category_id":29,"name":"Wattage","input_type":"number","created_at":"2025-07-31T08:39:30.000000Z"},{"id":16,"category_id":29,"name":"Serial Format","input_type":"text","created_at":"2025-07-31T08:39:30.000000Z"}]},{"id":30,"name":"Mounting Clamps","description":"Panel mounting accessories","created_by":1,"created_at":"2025-07-31T08:39:45.000000Z","updated_at":"2025-07-31T08:39:45.000000Z","creator":{"id":1,"name":"Super Administrator"},"category_attributes":[{"id":17,"category_id":30,"name":"Material","input_type":"text","created_at":"2025-07-31T08:39:45.000000Z"},{"id":18,"category_id":30,"name":"Weight Capacity","input_type":"number","created_at":"2025-07-31T08:39:45.000000Z"}]}],"first_page_url":"http:\/\/127.0.0.1:8001\/api\/categories?page=1","from":1,"last_page":1,"last_page_url":"http:\/\/127.0.0.1:8001\/api\/categories?page=1","links":[{"url":null,"label":"&laquo; Previous","active":false},{"url":"http:\/\/127.0.0.1:8001\/api\/categories?page=1","label":"1","active":true},{"url":null,"label":"Next &raquo;","active":false}],"next_page_url":null,"path":"http:\/\/127.0.0.1:8001\/api\/categories","per_page":15,"prev_page_url":null,"to":10,"total":10}

GET: 127.0.0.1:8001/api/inventory

Response

{"current_page":1,"data":[{"id":1,"product_id":1,"warehouse_id":1,"total_quantity":100,"barcode_type":"manufacturer","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":1,"category_id":1,"name":"Ware1","brand":"SunPower","model":"Maxeon 5","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:34:50.000000Z"},"warehouse":{"id":1,"company_id":1,"name":"WAREHOUSE","location":"Fresno, CA, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:28.000000Z","status":""},"barcodes":[{"id":1,"inventory_id":1,"barcode_value":"SPMAX5-SN001","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":2,"inventory_id":1,"barcode_value":"SPMAX5-SN002","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":3,"inventory_id":1,"barcode_value":"SPMAX5-SN003","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":2,"product_id":2,"warehouse_id":2,"total_quantity":150,"barcode_type":"generated","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":2,"category_id":1,"name":"Poly Panel 330W","brand":"Canadian Solar","model":"CS3K-330P","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":2,"company_id":1,"name":"Texas Solar Hub","location":"Austin, TX, US","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:12.000000Z","status":""},"barcodes":[{"id":4,"inventory_id":2,"barcode_value":"GEN-CS3K-TXWH-001","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":5,"inventory_id":2,"barcode_value":"GEN-CS3K-TXWH-002","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":3,"product_id":3,"warehouse_id":1,"total_quantity":30,"barcode_type":"manufacturer","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":3,"category_id":2,"name":"String Inverter 5kW","brand":"SMA","model":"Sunny Boy 5.0","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":1,"company_id":1,"name":"WAREHOUSE","location":"Fresno, CA, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:28.000000Z","status":""},"barcodes":[{"id":6,"inventory_id":3,"barcode_value":"SMA-SB5-SN101","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":7,"inventory_id":3,"barcode_value":"SMA-SB5-SN102","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":4,"product_id":3,"warehouse_id":3,"total_quantity":20,"barcode_type":"manufacturer","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":3,"category_id":2,"name":"String Inverter 5kW","brand":"SMA","model":"Sunny Boy 5.0","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":3,"company_id":4,"name":"East Coast Solar Dept","location":"Newark, NJ, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-11T16:21:12.000000Z","status":""},"barcodes":[{"id":8,"inventory_id":4,"barcode_value":"SMA-SB5-SN201","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":5,"product_id":5,"warehouse_id":2,"total_quantity":20,"barcode_type":"manufacturer","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":5,"category_id":3,"name":"Lithium Battery 10kWh","brand":"LG Chem","model":"RESU10H Prime","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":2,"company_id":1,"name":"Texas Solar Hub","location":"Austin, TX, US","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:12.000000Z","status":""},"barcodes":[{"id":9,"inventory_id":5,"barcode_value":"LGC-RESU10H-PALLET01","quantity":10,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":10,"inventory_id":5,"barcode_value":"LGC-RESU10H-PALLET02","quantity":10,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":6,"product_id":6,"warehouse_id":1,"total_quantity":500,"barcode_type":"generated","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":6,"category_id":4,"name":"Rooftop Mounting Kit - Aluminum","brand":"IronRidge","model":"XR100 Rail System","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":1,"company_id":1,"name":"WAREHOUSE","location":"Fresno, CA, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-21T21:03:28.000000Z","status":""},"barcodes":[{"id":11,"inventory_id":6,"barcode_value":"GEN-IRXR100-CAWH-BATCH001","quantity":50,"created_at":"2025-06-16T14:08:44.000000Z"}]},{"id":7,"product_id":4,"warehouse_id":3,"total_quantity":75,"barcode_type":"generated","created_at":"2025-06-16T14:08:44.000000Z","product":{"id":4,"category_id":2,"name":"Microinverter IQ7+","brand":"Enphase","model":"IQ7PLUS-72-2-US","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-19T18:26:27.000000Z"},"warehouse":{"id":3,"company_id":4,"name":"East Coast Solar Dept","location":"Newark, NJ, USA","created_by":1,"created_at":"2025-06-16T14:08:44.000000Z","updated_at":"2025-07-11T16:21:12.000000Z","status":""},"barcodes":[{"id":12,"inventory_id":7,"barcode_value":"GEN-IQ7P-NJWH-001","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":13,"inventory_id":7,"barcode_value":"GEN-IQ7P-NJWH-002","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"},{"id":14,"inventory_id":7,"barcode_value":"GEN-IQ7P-NJWH-003","quantity":1,"created_at":"2025-06-16T14:08:44.000000Z"}]}],"first_page_url":"http:\/\/127.0.0.1:8001\/api\/inventory?page=1","from":1,"last_page":1,"last_page_url":"http:\/\/127.0.0.1:8001\/api\/inventory?page=1","links":[{"url":null,"label":"&laquo; Previous","active":false},{"url":"http:\/\/127.0.0.1:8001\/api\/inventory?page=1","label":"1","active":true},{"url":null,"label":"Next &raquo;","active":false}],"next_page_url":null,"path":"http:\/\/127.0.0.1:8001\/api\/inventory","per_page":15,"prev_page_url":null,"to":7,"total":7}

### Settings - Example Responses

#### 1. Get User Profile (200 OK)
GET: 127.0.0.1:8001/api/settings/profile
Response:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "username": "johndoe",
    "email": "john.doe@company.com",
    "phone": "+1234567890",
    "role": "admin",
    "company_id": 1,
    "company": {
      "id": 1,
      "name": "Solar Energy Solutions",
      "type": "mother"
    }
  }
}
```

#### 2. Update User Profile (200 OK)
PUT: 127.0.0.1:8001/api/settings/profile
Request Body:
```json
{
  "name": "John Smith",
  "username": "johnsmith",
  "email": "john.smith@company.com",
  "phone": "+1987654321"
}
```
Response:
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": {
    "id": 1,
    "name": "John Smith",
    "username": "johnsmith",
    "email": "john.smith@company.com",
    "phone": "+1987654321",
    "role": "admin",
    "company_id": 1,
    "updated_at": "2025-01-15T10:30:00.000000Z"
  }
}
```

#### 3. Update Password (200 OK)
PUT: 127.0.0.1:8001/api/settings/profile/password
Request Body:
```json
{
  "current_password": "oldpassword123",
  "new_password": "newpassword456",
  "new_password_confirmation": "newpassword456"
}
```
Response:
```json
{
  "success": true,
  "message": "Password updated successfully"
}
```

#### 4. Get Company Profile (200 OK)
GET: 127.0.0.1:8001/api/settings/company
Response:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Solar Energy Solutions",
    "type": "mother",
    "address": "123 Solar Street, Energy City, EC 12345",
    "gst_number": "22AAAAA0000A1Z5",
    "contact_person": "Jane Manager",
    "email": "contact@solarenergy.com",
    "phone": "+1234567890",
    "bank_name": "Energy Bank",
    "bank_account_number": "1234567890",
    "bank_ifsc_code": "ENERGY0001",
    "bank_branch": "Main Branch",
    "upi_id": "solarenergy@upi",
    "logo": "company-logos/logo-1642534567.png",
    "status": "active",
    "created_at": "2025-01-01T00:00:00.000000Z",
    "updated_at": "2025-01-15T10:30:00.000000Z"
  }
}
```

#### 5. Update Company Profile (200 OK)
PUT: 127.0.0.1:8001/api/settings/company
Request Body:
```json
{
  "name": "Advanced Solar Solutions",
  "type": "franchise",
  "address": "456 Energy Avenue, Solar City, SC 67890",
  "gst_number": "22BBBBB0000B1Z5",
  "contact_person": "Bob Manager",
  "email": "info@advancedsolar.com",
  "phone": "+1987654321",
  "bank_name": "Solar Bank",
  "bank_account_number": "0987654321",
  "bank_ifsc_code": "SOLAR0001",
  "bank_branch": "Energy Branch",
  "upi_id": "advancedsolar@upi",
  "status": true
}
```
Response:
```json
{
  "success": true,
  "message": "Company profile updated successfully",
  "data": {
    "id": 1,
    "name": "Advanced Solar Solutions",
    "type": "franchise",
    "address": "456 Energy Avenue, Solar City, SC 67890",
    "gst_number": "22BBBBB0000B1Z5",
    "contact_person": "Bob Manager",
    "email": "info@advancedsolar.com",
    "phone": "+1987654321",
    "bank_name": "Solar Bank",
    "bank_account_number": "0987654321",
    "bank_ifsc_code": "SOLAR0001",
    "bank_branch": "Energy Branch",
    "upi_id": "advancedsolar@upi",
    "logo": "company-logos/logo-1642534567.png",
    "status": "active",
    "updated_at": "2025-01-15T11:00:00.000000Z"
  }
}
```

#### 6. Upload Company Logo (200 OK)
POST: 127.0.0.1:8001/api/settings/company/logo
Request: multipart/form-data with logo file
Response:
```json
{
  "success": true,
  "message": "Logo uploaded successfully",
  "data": {
    "logo_url": "/storage/company-logos/logo-1642534567.png"
  }
}
```

#### 7. Delete Company Logo (200 OK)
DELETE: 127.0.0.1:8001/api/settings/company/logo
Response:
```json
{
  "success": true,
  "message": "Logo deleted successfully"
}
```

#### 8. Get Available Currencies (200 OK)
GET: 127.0.0.1:8001/api/settings/currencies/available
Response:
```json
{
  "success": true,
  "data": [
    {
      "code": "INR",
      "name": "Indian Rupee",
      "symbol": "₹"
    },
    {
      "code": "USD",
      "name": "US Dollar",
      "symbol": "$"
    },
    {
      "code": "EUR",
      "name": "Euro",
      "symbol": "€"
    },
    {
      "code": "GBP",
      "name": "British Pound",
      "symbol": "£"
    },
    {
      "code": "AUD",
      "name": "Australian Dollar",
      "symbol": "A$"
    },
    {
      "code": "CAD",
      "name": "Canadian Dollar",
      "symbol": "C$"
    }
  ]
}
```

#### 9. Get Currency Settings (200 OK)
GET: 127.0.0.1:8001/api/settings/currency
Response:
```json
{
  "success": true,
  "data": {
    "currency": {
      "code": "INR",
      "name": "Indian Rupee",
      "symbol": "₹"
    },
    "decimal_places": 2,
    "thousand_separator": ",",
    "decimal_separator": "."
  }
}
```

#### 10. Update Currency Settings (200 OK)
PUT: 127.0.0.1:8001/api/settings/currency
Request Body:
```json
{
  "currency_code": "USD",
  "decimal_places": 2,
  "thousand_separator": ",",
  "decimal_separator": "."
}
```
Response:
```json
{
  "success": true,
  "message": "Currency settings updated successfully"
}
```

#### 11. Get General Settings (200 OK)
GET: 127.0.0.1:8001/api/settings/general
Response:
```json
{
  "success": true,
  "data": {
    "timezone": "Asia/Kolkata",
    "date_format": "DD/MM/YYYY",
    "time_format": "24",
    "fiscal_year_start": "04-01",
    "default_warehouse_id": 1,
    "auto_backup": true,
    "backup_frequency": "weekly"
  }
}
```

#### 12. Update General Settings (200 OK)
PUT: 127.0.0.1:8001/api/settings/general
Request Body:
```json
{
  "timezone": "America/New_York",
  "date_format": "MM/DD/YYYY",
  "time_format": "12",
  "fiscal_year_start": "01-01",
  "default_warehouse_id": 2,
  "auto_backup": true,
  "backup_frequency": "daily"
}
```
Response:
```json
{
  "success": true,
  "message": "General settings updated successfully"
}
```

#### 13. Get Template Settings (200 OK)
GET: 127.0.0.1:8001/api/settings/templates
Response:
```json
{
  "success": true,
  "data": {
    "quotation_template": "modern",
    "invoice_template": "professional",
    "quotation_terms": "This quotation is valid for 30 days from the date of issue. Prices are subject to change without notice.",
    "invoice_terms": "Payment due within 30 days of invoice date. Late payments may incur additional charges.",
    "quotation_footer": "Thank you for considering our solar energy solutions!",
    "invoice_footer": "Thank you for your business. Go green with solar energy!",
    "show_company_logo": true,
    "show_bank_details": true
  }
}
```

#### 14. Update Template Settings (200 OK)
PUT: 127.0.0.1:8001/api/settings/templates
Request Body:
```json
{
  "quotation_template": "classic",
  "invoice_template": "modern",
  "quotation_terms": "Quotation valid for 45 days. All prices include installation.",
  "invoice_terms": "Payment due within 15 days. Early payment discount available.",
  "quotation_footer": "Leading the solar revolution!",
  "invoice_footer": "Powered by renewable energy solutions.",
  "show_company_logo": true,
  "show_bank_details": false
}
```
Response:
```json
{
  "success": true,
  "message": "Template settings updated successfully"
}
```

#### 15. Get All Settings (200 OK)
GET: 127.0.0.1:8001/api/settings/all
Response:
```json
{
  "success": true,
  "data": {
    "profile": {
      "id": 1,
      "name": "John Doe",
      "username": "johndoe",
      "email": "john.doe@company.com",
      "phone": "+1234567890",
      "role": "admin",
      "company_id": 1,
      "company": {
        "id": 1,
        "name": "Solar Energy Solutions",
        "type": "mother"
      }
    },
    "company": {
      "id": 1,
      "name": "Solar Energy Solutions",
      "type": "mother",
      "address": "123 Solar Street, Energy City, EC 12345",
      "gst_number": "22AAAAA0000A1Z5",
      "contact_person": "Jane Manager",
      "email": "contact@solarenergy.com",
      "phone": "+1234567890",
      "bank_name": "Energy Bank",
      "bank_account_number": "1234567890",
      "bank_ifsc_code": "ENERGY0001",
      "bank_branch": "Main Branch",
      "upi_id": "solarenergy@upi",
      "logo": "company-logos/logo-1642534567.png",
      "status": "active"
    },
    "currency": {
      "currency": {
        "code": "INR",
        "name": "Indian Rupee",
        "symbol": "₹"
      },
      "decimal_places": 2,
      "thousand_separator": ",",
      "decimal_separator": "."
    },
    "general": {
      "timezone": "Asia/Kolkata",
      "date_format": "DD/MM/YYYY",
      "time_format": "24",
      "fiscal_year_start": "04-01",
      "default_warehouse_id": 1,
      "auto_backup": true,
      "backup_frequency": "weekly"
    },
    "templates": {
      "quotation_template": "modern",
      "invoice_template": "professional",
      "quotation_terms": "This quotation is valid for 30 days from the date of issue.",
      "invoice_terms": "Payment due within 30 days of invoice date.",
      "quotation_footer": "Thank you for considering our solar energy solutions!",
      "invoice_footer": "Thank you for your business. Go green with solar energy!",
      "show_company_logo": true,
      "show_bank_details": true
    }
  }
}
```

#### Error Responses

##### Validation Error (422 Unprocessable Entity)
```json
{
  "success": false,
  "errors": {
    "email": ["The email has already been taken."],
    "new_password": ["The new password confirmation does not match."]
  }
}
```

##### Unauthorized Access (403 Forbidden)
```json
{
  "success": false,
  "message": "Insufficient permissions to access this resource"
}
```

##### Company Not Found (404 Not Found)
```json
{
  "success": false,
  "message": "No company associated with user"
}
```

##### File Upload Error (422 Unprocessable Entity)
```json
{
  "success": false,
  "errors": {
    "logo": ["The logo must be an image.", "The logo may not be greater than 2048 kilobytes."]
  }
}
```

---

### Quotations - Example Responses

1) Create Quotation (201 Created)
Response headers: Content-Type: application/json
Body:
{
  "id": 101,
  "number": "Q-202508-0001",
  "customer_id": null,
  "customer_name": "Acme Industries",
  "date": "2025-08-01",
  "valid_till": "2025-08-31",
  "subtotal": "100000.00",
  "tax": "18000.00",
  "discount": "5000.00",
  "total": "113000.00",
  "status": "sent",
  "notes": "Please review",
  "is_hidden": false,
  "created_by": 1,
  "created_at": "2025-08-01T08:00:00.000000Z",
  "updated_at": "2025-08-01T08:00:00.000000Z",
  "items": [
    {
      "id": 201,
      "quotation_id": 101,
      "product_id": 12,
      "name": "Solar Inverter Model X",
      "sku": "INV-X-1000",
      "qty": "2.00",
      "unit_price": "40000.00",
      "tax": "7200.00",
      "discount": "0.00",
      "total": "87200.00",
      "created_at": "2025-08-01T08:00:00.000000Z",
      "updated_at": "2025-08-01T08:00:00.000000Z"
    },
    {
      "id": 202,
      "quotation_id": 101,
      "product_id": null,
      "name": "Custom Installation (onsite)",
      "sku": "INST-ONSITE",
      "qty": "1.00",
      "unit_price": "12800.00",
      "tax": "2880.00",
      "discount": "5000.00",
      "total": "10680.00",
      "created_at": "2025-08-01T08:00:00.000000Z",
      "updated_at": "2025-08-01T08:00:00.000000Z"
    }
  ]
}

2) List Quotations (200 OK) — paginated
{
  "current_page": 1,
  "data": [
    {
      "id": 101,
      "number": "Q-202508-0001",
      "customer_name": "Acme Industries",
      "date": "2025-08-01",
      "total": "113000.00",
      "status": "sent",
      "is_hidden": false,
      "items": [
        { "id":201, "name":"Solar Inverter Model X", "qty":"2.00", "total":"87200.00" },
        { "id":202, "name":"Custom Installation (onsite)", "qty":"1.00", "total":"10680.00" }
      ]
    }
    // ...other quotations...
  ],
  "first_page_url": "...",
  "from": 1,
  "last_page": 10,
  "per_page": 15,
  "total": 150
}

3) Show Quotation (200 OK)
{
  "id": 101,
  "number": "Q-202508-0001",
  "customer_name": "Acme Industries",
  "date": "2025-08-01",
  "valid_till": "2025-08-31",
  "subtotal": "100000.00",
  "tax": "18000.00",
  "discount": "5000.00",
  "total": "113000.00",
  "status": "sent",
  "notes": "Please review",
  "is_hidden": false,
  "items": [
    { "id":201, "product_id":12, "name":"Solar Inverter Model X", "qty":"2.00", "unit_price":"40000.00", "total":"87200.00" },
    { "id":202, "product_id":null, "name":"Custom Installation (onsite)", "qty":"1.00", "unit_price":"12800.00", "total":"10680.00" }
  ]
}

4) Update Quotation (200 OK)
Response: updated quotation object (same shape as Show). Example changes reflected in `items` (new item with new id, updated existing items).

5) Hide / Soft-delete / Force-delete (200 OK)
- Hide (DELETE ?hide=true)
  { "message": "Quotation hidden" }
- Soft-delete (DELETE)
  { "message": "Quotation soft-deleted" }
- Force-delete (DELETE ?force=true)
  { "message": "Quotation permanently deleted" }

6) Export PDF
- Request: GET /api/v1/quotations/{id}/pdf
- Response: Content-Type: application/pdf (binary). If `stream=1` returns inline stream, otherwise download attachment.

Notes
- Numeric fields in responses are strings when returned from decimal columns; adapt client parsing accordingly.
- Timestamps in ISO8601 with microseconds (Laravel default).
- Settings endpoints return consistent JSON structure with `success` boolean and `data`/`message` fields
- All monetary and numeric values maintain precision for business calculations
- File uploads for company logos return storage URLs for immediate use
- Permission-based access ensures security across different user roles
- Validation errors provide detailed field-level feedback for client-side handling
- Currency settings affect global application formatting and display
- Template settings enable customization of business documents (quotations/invoices)

---

### Invoices - Example Responses

#### 1. List Invoices (200 OK)
GET: 127.0.0.1:8001/api/invoices?per_page=10&search=INV-2025
Response:
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "company_id": 1,
                "customer_id": 1,
                "invoice_number": "INV-202501-0001",
                "reference_number": "PO-2025-001",
                "invoice_date": "2025-01-15",
                "due_date": "2025-02-14",
                "invoice_type": "tax_invoice",
                "status": "sent",
                "currency": "USD",
                "subtotal": "10000.00",
                "discount_type": "percentage",
                "discount_value": "5.00",
                "total_discount": "500.00",
                "tax_rate": "18.00",
                "total_tax": "1710.00",
                "shipping_cost": "100.00",
                "total_amount": "11310.00",
                "notes": "Thanks for your business",
                "terms_and_conditions": "Payment due within 30 days",
                "paid_at": null,
                "created_by": 1,
                "updated_by": null,
                "created_at": "2025-01-15T10:00:00.000000Z",
                "updated_at": "2025-01-15T10:00:00.000000Z",
                "customer": {
                    "id": 1,
                    "name": "John Doe",
                    "email": "john@example.com",
                    "phone": "1234567890"
                },
                "company": {
                    "id": 1,
                    "name": "Solar Energy Solutions",
                    "type": "mother"
                },
                "items": [
                    {
                        "id": 1,
                        "invoice_id": 1,
                        "product_id": 1,
                        "quantity": "10.00",
                        "unit_price": "500.00",
                        "discount_percentage": "2.00",
                        "tax_rate": "18.00",
                        "line_total": "5000.00",
                        "line_discount": "100.00",
                        "line_tax": "882.00",
                        "total": "5782.00",
                        "product": {
                            "id": 1,
                            "name": "Solar Panel 550W",
                            "brand": "SunPower",
                            "model": "SPR-MAX5-550"
                        }
                    }
                ]
            }
        ],
        "first_page_url": "http://127.0.0.1:8001/api/invoices?page=1",
        "from": 1,
        "last_page": 1,
        "last_page_url": "http://127.0.0.1:8001/api/invoices?page=1",
        "next_page_url": null,
        "path": "http://127.0.0.1:8001/api/invoices",
        "per_page": 10,
        "prev_page_url": null,
        "to": 1,
        "total": 1
    },
    "message": "Invoices retrieved successfully"
}
```

#### 2. Create Invoice (201 Created)
POST: 127.0.0.1:8001/api/invoices
Request Body:
```json
{
    "customer_id": 1,
    "invoice_date": "2025-01-15",
    "due_date": "2025-02-14",
    "reference_number": "PO-2025-002",
    "invoice_type": "tax_invoice",
    "currency": "USD",
    "tax_rate": 18,
    "discount_type": "percentage",
    "discount_value": 5,
    "shipping_cost": 100,
    "notes": "Thank you for choosing solar energy",
    "terms_and_conditions": "Payment due within 30 days of invoice date",
    "items": [
        {
            "product_id": 1,
            "quantity": 20,
            "unit_price": 550,
            "discount_percentage": 3,
            "tax_rate": 18
        },
        {
            "product_id": 2,
            "quantity": 1,
            "unit_price": 5000,
            "tax_rate": 18
        }
    ]
}
```
Response:
```json
{
    "success": true,
    "data": {
        "id": 2,
        "company_id": 1,
        "customer_id": 1,
        "invoice_number": "INV-202501-0002",
        "reference_number": "PO-2025-002",
        "invoice_date": "2025-01-15",
        "due_date": "2025-02-14",
        "invoice_type": "tax_invoice",
        "status": "draft",
        "currency": "USD",
        "subtotal": "16000.00",
        "discount_type": "percentage",
        "discount_value": "5.00",
        "total_discount": "1130.00",
        "tax_rate": "18.00",
        "total_tax": "2676.60",
        "shipping_cost": "100.00",
        "total_amount": "17646.60",
        "notes": "Thank you for choosing solar energy",
        "terms_and_conditions": "Payment due within 30 days of invoice date",
        "paid_at": null,
        "created_by": 1,
        "updated_by": null,
        "created_at": "2025-01-15T11:00:00.000000Z",
        "updated_at": "2025-01-15T11:00:00.000000Z",
        "customer": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "1234567890"
        },
        "company": {
            "id": 1,
            "name": "Solar Energy Solutions",
            "type": "mother"
        },
        "items": [
            {
                "id": 2,
                "invoice_id": 2,
                "product_id": 1,
                "quantity": "20.00",
                "unit_price": "550.00",
                "discount_percentage": "3.00",
                "tax_rate": "18.00",
                "line_total": "11000.00",
                "line_discount": "330.00",
                "line_tax": "1920.60",
                "total": "12590.60",
                "product": {
                    "id": 1,
                    "name": "Solar Panel 550W",
                    "brand": "SunPower",
                    "model": "SPR-MAX5-550"
                }
            },
            {
                "id": 3,
                "invoice_id": 2,
                "product_id": 2,
                "quantity": "1.00",
                "unit_price": "5000.00",
                "discount_percentage": "0.00",
                "tax_rate": "18.00",
                "line_total": "5000.00",
                "line_discount": "0.00",
                "line_tax": "756.00",
                "total": "5756.00",
                "product": {
                    "id": 2,
                    "name": "Solar Inverter 5kW",
                    "brand": "SMA",
                    "model": "Sunny Boy 5.0"
                }
            }
        ]
    },
    "message": "Invoice created successfully"
}
```

#### 3. View Single Invoice (200 OK)
GET: 127.0.0.1:8001/api/invoices/1
Response:
```json
{
    "success": true,
    "data": {
        "id": 1,
        "company_id": 1,
        "customer_id": 1,
        "invoice_number": "INV-202501-0001",
        "reference_number": "PO-2025-001",
        "invoice_date": "2025-01-15",
        "due_date": "2025-02-14",
        "invoice_type": "tax_invoice",
        "status": "sent",
        "currency": "USD",
        "subtotal": "10000.00",
        "discount_type": "percentage",
        "discount_value": "5.00",
        "total_discount": "500.00",
        "tax_rate": "18.00",
        "total_tax": "1710.00",
        "shipping_cost": "100.00",
        "total_amount": "11310.00",
        "notes": "Thanks for your business",
        "terms_and_conditions": "Payment due within 30 days",
        "paid_at": null,
        "created_by": 1,
        "updated_by": null,
        "created_at": "2025-01-15T10:00:00.000000Z",
        "updated_at": "2025-01-15T10:00:00.000000Z",
        "customer": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "1234567890",
            "address": "123 Solar Street",
            "city": "Sun City",
            "state": "Solar State"
        },
        "company": {
            "id": 1,
            "name": "Solar Energy Solutions",
            "type": "mother",
            "address": "456 Energy Avenue",
            "gst_number": "22AAAAA0000A1Z5",
            "contact_person": "Jane Manager",
            "email": "contact@solarenergy.com",
            "phone": "+1234567890"
        },
        "items": [
            {
                "id": 1,
                "invoice_id": 1,
                "product_id": 1,
                "quantity": "10.00",
                "unit_price": "500.00",
                "discount_percentage": "2.00",
                "tax_rate": "18.00",
                "line_total": "5000.00",
                "line_discount": "100.00",
                "line_tax": "882.00",
                "total": "5782.00",
                "product": {
                    "id": 1,
                    "category_id": 1,
                    "name": "Solar Panel 550W",
                    "brand": "SunPower",
                    "model": "SPR-MAX5-550"
                }
            }
        ]
    },
    "message": "Invoice retrieved successfully"
}
```

#### 4. Update Invoice (200 OK)
PUT: 127.0.0.1:8001/api/invoices/1
Request Body:
```json
{
    "customer_id": 1,
    "invoice_date": "2025-01-15",
    "due_date": "2025-02-14",
    "reference_number": "PO-2025-001-UPDATED",
    "invoice_type": "tax_invoice",
    "status": "sent",
    "currency": "USD",
    "items": [
        {
            "product_id": 1,
            "quantity": 15,
            "unit_price": 500,
            "tax_rate": 18
        }
    ]
}
```
Response:
```json
{
    "success": true,
    "data": {
        "id": 1,
        "invoice_number": "INV-202501-0001",
        "reference_number": "PO-2025-001-UPDATED",
        "status": "sent",
        "total_amount": "8850.00",
        "updated_at": "2025-01-15T12:00:00.000000Z"
    },
    "message": "Invoice updated successfully"
}
```

#### 5. Mark Invoice as Paid (200 OK)
PUT: 127.0.0.1:8001/api/invoices/1/mark-as-paid
Response:
```json
{
    "success": true,
    "data": {
        "id": 1,
        "invoice_number": "INV-202501-0001",
        "status": "paid",
        "paid_at": "2025-01-15T13:30:00.000000Z",
        "updated_by": 1,
        "updated_at": "2025-01-15T13:30:00.000000Z"
    },
    "message": "Invoice marked as paid successfully"
}
```

#### 6. Delete Invoice (200 OK)
DELETE: 127.0.0.1:8001/api/invoices/1
Response:
```json
{
    "success": true,
    "message": "Invoice deleted successfully (will be permanently deleted after 24 hours)"
}
```

#### 7. Force Delete Old Invoices (200 OK)
DELETE: 127.0.0.1:8001/api/invoices/force-delete
Response:
```json
{
    "success": true,
    "message": "3 invoices permanently deleted"
}
```

#### 8. Get Invoice Statistics (200 OK)
GET: 127.0.0.1:8001/api/invoices/statistics
Response:
```json
{
    "success": true,
    "data": {
        "total_invoices": 150,
        "total_amount": "2500000.00",
        "paid_invoices": 120,
        "pending_invoices": 20,
        "overdue_invoices": 8,
        "draft_invoices": 2
    },
    "message": "Invoice statistics retrieved successfully"
}
```

#### Error Responses

##### Validation Error (422 Unprocessable Entity)
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "customer_id": ["The customer id field is required."],
        "due_date": ["The due date must be a date after or equal to invoice date."],
        "items.0.quantity": ["The items.0.quantity must be at least 0.01."]
    }
}
```

##### Cannot Update Paid Invoice (422 Unprocessable Entity)
```json
{
    "success": false,
    "message": "Cannot update a paid invoice"
}
```

##### Cannot Delete Paid Invoice (422 Unprocessable Entity)
```json
{
    "success": false,
    "message": "Cannot delete a paid invoice"
}
```

##### Invoice Not Found (404 Not Found)
```json
{
    "success": false,
    "message": "Invoice not found"
}
```

##### Server Error (500 Internal Server Error)
```json
{
    "success": false,
    "message": "Error creating invoice: Database connection failed"
}
```