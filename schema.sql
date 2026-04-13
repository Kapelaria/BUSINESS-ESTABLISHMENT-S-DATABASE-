Table Customers {
  customer_id int [pk, increment]
  first_name varchar(50)
  last_name varchar(50)
  email varchar(100)
  phone varchar(20)
  address text
}

Table TourPackages {
  package_id int [pk, increment]
  package_name varchar(100)
  description text
  price decimal(10,2)
  duration_days int
}

Table Staff {
  staff_id int [pk, increment]
  first_name varchar(50)
  last_name varchar(50)
  position varchar(50)
  email varchar(100)
}

Table Bookings {
  booking_id int [pk, increment]
  customer_id int [ref: > Customers.customer_id]
  package_id int [ref: > TourPackages.package_id]
  booking_date date
  status varchar(50)
}

Table StaffAssignments {
  assignment_id int [pk, increment]
  package_id int [ref: > TourPackages.package_id]
  staff_id int [ref: > Staff.staff_id]
  role varchar(50)
}

Table Payments {
  payment_id int [pk, increment]
  booking_id int [ref: > Bookings.booking_id]
  amount decimal(10,2)
  payment_date date
  payment_method varchar(50)
}


