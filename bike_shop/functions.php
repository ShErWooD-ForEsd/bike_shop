<?php

function sqlAllCustomers(): string
{
    return "SELECT last_name, first_name FROM customers ORDER BY last_name, first_name";
}

function sqlAvailableBikes(): string
{
    return "SELECT * FROM `bikes` WHERE available=1;";
}

function sqlAllBikesByPrice(): string
{
    return "SELECT * FROM `bikes` ORDER BY hourly_rate DESC;";
}

function sqlOpenRentals(): string
{
    return "SELECT rentals.end_time FROM `rentals` WHERE rentals.end_time is NULL;";
}

function sqlJoinRentalsCustomers(): string
{
    return "SELECT rentals.rental_id, rentals.bike_id, rentals.customer_id, rentals.start_time, rentals.end_time, rentals.total_cost, customers.first_name, customers.last_name, customers.phone, customers.email FROM rentals JOIN customers ON customers.customer_id WHERE rentals.customer_id = customers.customer_id;";
}

function JoinRentalsBikes(): string
{
    return "SELECT rentals.rental_id, rentals.bike_id, rentals.customer_id, rentals.start_time, rentals.end_time, rentals.total_cost, bikes.model, bikes.type, bikes.hourly_rate, bikes.available FROM rentals JOIN bikes ON bikes.bike_id WHERE rentals.bike_id = bikes.bike_id;";
}

function sqlTop3Bikes(): string
{
    return "SELECT * FROM bikes ORDER BY bikes.hourly_rate DESC LIMIT 3;";
}

function sqlMultiJoinRentals(): string
{
    return "SELECT rentals.rental_id, rentals.bike_id, rentals.customer_id, rentals.start_time, rentals.end_time, rentals.total_cost, bikes.model, bikes.type, bikes.hourly_rate, bikes.available, customers.first_name, customers.last_name, customers.phone, customers.email FROM rentals JOIN customers ON rentals.customer_id = customers.customer_id JOIN bikes ON rentals.bike_id = bikes.bike_id;";
}

function sqlUpdateCloseRental(): string
{ 
    return "UPDATE rentals SET end_time = NOW() WHERE rental_id = 3;";
}

function sqlUpdateBikeUnavailable(): string
{
    return "UPDATE bikes SET available = o WHERE bike_id = 4;";
}
