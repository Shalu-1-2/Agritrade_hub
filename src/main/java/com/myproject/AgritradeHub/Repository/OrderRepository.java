package com.myproject.AgritradeHub.Repository;

import java.util.List;

import org.springframework.data.jpa.repository.JpaRepository;

import com.myproject.AgritradeHub.Model.Orders;
import com.myproject.AgritradeHub.Model.Users;

public interface OrderRepository extends JpaRepository<Orders,Long> {

	List<Orders> findAllByFarmer(Users farmer);

	List<Orders> findAllByMerchant(Users merchant);


}
