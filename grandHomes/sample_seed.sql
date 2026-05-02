INSERT INTO site_instances(instance_key,instance_name,mode,domain_name,url_prefix,theme,status) VALUES
('canada','Canada Website','prefix','mydomain.com','canada','dark',1),
('india','India Website','prefix','mydomain.com','india','white',1);

INSERT INTO global_settings(instance_key,setting_key,setting_value) VALUES
('canada','site_logo','CANADA LOGO'),
('canada','footer_desc','Premium Interior Solutions Canada'),
('canada','phone','+1 000000000'),
('canada','email','info@mydomain.com'),
('india','site_logo','INDIA LOGO'),
('india','footer_desc','Affordable Interior Solutions India'),
('india','phone','+91 9999999999'),
('india','email','info@mydomain.in');

INSERT INTO seo_pages(instance_key,page_slug,meta_title,meta_description) VALUES
('canada','home','Canada Interior Design Home','Premium Canada Interior Design'),
('canada','services','Canada Interior Services','Luxury Interior Services Canada'),
('india','home','India Interior Design Home','Affordable India Interior Design'),
('india','services','India Interior Services','Modern Interior Services India');

INSERT INTO page_content(instance_key,page_slug,section_key,title,description,button_text) VALUES
('canada','home','hero','Luxury Interior Design Canada','Premium living space transformation.',''),
('canada','services','hero','Canada Premium Services','We build luxury interiors.','Book Now'),
('india','home','hero','Affordable Interior Design India','Modern budget-friendly interiors.',''),
('india','services','hero','India Smart Services','Elegant affordable designs.','Contact Now');

INSERT INTO blogs(instance_key,blog_slug,title,description,meta_title,meta_description) VALUES
('canada','interior-trends','Top Interior Trends Canada','Latest premium interior trends.','Interior Trends Canada','Top blog'),
('india','modular-kitchen-guide','Modular Kitchen Guide India','Smart kitchen ideas.','Kitchen Guide India','Top blog');
