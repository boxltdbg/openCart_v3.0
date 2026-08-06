<?php
class ControllerExtensionShippingBoxnow extends Controller {
	//https://widget-cdn.boxnow.bg/map-widget/client/v4.js
	private $error = array();

	public function index() {
		$this->load->language('extension/shipping/boxnow');

		$this->document->setTitle($this->language->get('heading_title'));
		
		$data['heading_title'] 	= $this->language->get('heading_title');
		$data['text_edit'] 		= $this->language->get('text_edit');

		$this->load->model('setting/setting');

		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			// Initialize an array to store the processed weight values
			$processed_weight_values = array();
		
			// Check if 'shipping_boxnow_weight_value' exists in the POST data
			if (!empty($_POST['shipping_boxnow_weight_value'])) {
				foreach ($_POST['shipping_boxnow_weight_value'] as $weight_value) {
					// Check if 'price' exists in the current $weight_value
					$price = isset($weight_value['price']) ? (float)str_replace(',', '.', $weight_value['price']) : 0;
		
					// Format 'from' and 'to' values
					$from = (float)str_replace(',', '.', $weight_value['from']);
					$to = (float)str_replace(',', '.', $weight_value['to']);
		
					// Append the processed weight value to the array
					$processed_weight_values[] = array(
						'from' => $from,
						'to' => $to,
						'price' => $price,
					);
				}
			}
		
			// Update the 'shipping_boxnow_weight_value' in $_POST
			$_POST['shipping_boxnow_weight_value'] = $processed_weight_values;
		
			// Ако нито един checkbox не е отметнат, $_POST не съдържа ключа — записваме празен масив
			if (!isset($_POST['shipping_boxnow_categories'])) {
				$_POST['shipping_boxnow_categories'] = array();
			}

			// Update the setting (You can insert into the database if needed)
			$this->model_setting_setting->editSetting('shipping_boxnow', $_POST);
		
			$this->session->data['success'] = $this->language->get('text_success');
		
			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=shipping', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=shipping', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/shipping/boxnow', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/shipping/boxnow', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=shipping', true);

		if (isset($this->request->post['shipping_boxnow_api_url'])) {
			$data['shipping_boxnow_api_url'] = $this->request->post['shipping_boxnow_api_url'];
		} else {
			$data['shipping_boxnow_api_url'] = $this->config->get('shipping_boxnow_api_url');
		}
		
		if (isset($this->request->post['shipping_boxnow_client_id'])) {
			$data['shipping_boxnow_client_id'] = $this->request->post['shipping_boxnow_client_id'];
		} else {
			$data['shipping_boxnow_client_id'] = $this->config->get('shipping_boxnow_client_id');
		}		
		
		if (isset($this->request->post['shipping_boxnow_client_secret'])) {
			$data['shipping_boxnow_client_secret'] = $this->request->post['shipping_boxnow_client_secret'];
		} else {
			$data['shipping_boxnow_client_secret'] = $this->config->get('shipping_boxnow_client_secret');
		}
		
		if (isset($this->request->post['shipping_boxnow_warehouse_number'])) {
			$data['shipping_boxnow_warehouse_number'] = $this->request->post['shipping_boxnow_warehouse_number'];
		} else {
			$data['shipping_boxnow_warehouse_number'] = $this->config->get('shipping_boxnow_warehouse_number');
		}

		if (isset($this->request->post['shipping_boxnow_partner_id'])) {
			$data['shipping_boxnow_partner_id'] = $this->request->post['shipping_boxnow_partner_id'];
		} else {
			$data['shipping_boxnow_partner_id'] = $this->config->get('shipping_boxnow_partner_id');
		}

		if (isset($this->request->post['shipping_boxnow_partner_name'])) {
			$data['shipping_boxnow_partner_name'] = $this->request->post['shipping_boxnow_partner_name'];
		} else {
			$data['shipping_boxnow_partner_name'] = $this->config->get('shipping_boxnow_partner_name');
		}

		if (isset($this->request->post['shipping_boxnow_partner_email'])) {
			$data['shipping_boxnow_partner_email'] = $this->request->post['shipping_boxnow_partner_email'];
		} else {
			$data['shipping_boxnow_partner_email'] = $this->config->get('shipping_boxnow_partner_email');
		}

		if (isset($this->request->post['shipping_boxnow_partner_phone'])) {
			$shipping_boxnow_partner_phone = $this->request->post['shipping_boxnow_partner_phone'];

			// Remove all spaces and dashes from the phone number
			$shipping_boxnow_partner_phone = str_replace([' ', '-'], '', $shipping_boxnow_partner_phone);

			// Regular expression to match and enforce phone number format
			$re = '/^(?:\+?359|0)?/m';
			$shipping_boxnow_partner_phone = preg_replace($re, '+359', $shipping_boxnow_partner_phone);

			// Check if the phone number starts with +359 followed by 9 digits
			$pattern = '/^\+359\d{9}$/';

			if (preg_match($pattern, $shipping_boxnow_partner_phone)) {
				$data['shipping_boxnow_partner_phone'] = $shipping_boxnow_partner_phone;
			} else {
				// If the phone number does not match the pattern, do not save it
				$data['shipping_boxnow_partner_phone'] = '';
			}
		} else {
			$data['shipping_boxnow_partner_phone'] = $this->config->get('shipping_boxnow_partner_phone');
		}

		if (isset($this->request->post['shipping_boxnow_cost'])) {
			$data['shipping_boxnow_cost'] = $this->request->post['shipping_boxnow_cost'];
		} else {
			$data['shipping_boxnow_cost'] = $this->config->get('shipping_boxnow_cost');
		}

		if (isset($this->request->post['shipping_boxnow_free_shipping'])) {
			$data['shipping_boxnow_free_shipping'] = $this->request->post['shipping_boxnow_free_shipping'];
		} else {
			$data['shipping_boxnow_free_shipping'] = $this->config->get('shipping_boxnow_free_shipping');
		}

		if (isset($this->request->post['shipping_boxnow_tax_class_id'])) {
			$data['shipping_boxnow_tax_class_id'] = $this->request->post['shipping_boxnow_tax_class_id'];
		} else {
			$data['shipping_boxnow_tax_class_id'] = $this->config->get('shipping_boxnow_tax_class_id');
		}

		$this->load->model('localisation/tax_class');

		$data['tax_classes'] = $this->model_localisation_tax_class->getTaxClasses();

		if (isset($this->request->post['shipping_boxnow_geo_zone_id'])) {
			$data['shipping_boxnow_geo_zone_id'] = $this->request->post['shipping_boxnow_geo_zone_id'];
		} else {
			$data['shipping_boxnow_geo_zone_id'] = $this->config->get('shipping_boxnow_geo_zone_id');
		}

		$this->load->model('localisation/geo_zone');

		$data['geo_zones'] = $this->model_localisation_geo_zone->getGeoZones();

		if (isset($this->request->post['shipping_boxnow_status'])) {
			$data['shipping_boxnow_status'] = $this->request->post['shipping_boxnow_status'];
		} else {
			$data['shipping_boxnow_status'] = $this->config->get('shipping_boxnow_status');
		}

		if (isset($this->request->post['shipping_boxnow_sort_order'])) {
			$data['shipping_boxnow_sort_order'] = $this->request->post['shipping_boxnow_sort_order'];
		} else {
			$data['shipping_boxnow_sort_order'] = $this->config->get('shipping_boxnow_sort_order');
		}

		  // start weight
		if (isset($this->request->post['shipping_boxnow_weight_type'])) {
			$data['shipping_boxnow_weight_type'] = $this->request->post['shipping_boxnow_weight_type'];
		} else {
			$data['shipping_boxnow_weight_type'] = $this->config->get('shipping_boxnow_weight_type');
		}
		
		if (isset($this->request->post['shipping_boxnow_default_weight'])) {
			$data['shipping_boxnow_default_weight'] = $this->request->post['shipping_boxnow_default_weight'];
		} else {
			$data['shipping_boxnow_default_weight'] = $this->config->get('shipping_boxnow_default_weight');
		}
		// end weight

		if (isset($this->request->post['shipping_boxnow_payment_modules'])) {
			$data['shipping_boxnow_payment_modules'] = $this->request->post['shipping_boxnow_payment_modules'];
		} else {
			$data['shipping_boxnow_payment_modules'] = $this->config->get('shipping_boxnow_payment_modules');
		}

		if (isset($this->request->post['shipping_boxnow_free_weight'])) {
			$data['shipping_boxnow_free_weight'] = $this->request->post['shipping_boxnow_free_weight'];
		} else {
			$data['shipping_boxnow_free_weight'] = $this->config->get('shipping_boxnow_free_weight');
		}

		if (isset($this->request->post['shipping_boxnow_weight'])) {
			$data['shipping_boxnow_weight'] = $this->request->post['shipping_boxnow_weight'];
		} else {
			$data['shipping_boxnow_weight'] = $this->config->get('shipping_boxnow_weight');
		}
		
		$data['shipping_boxnow_weight_value'] = array();
		if (isset($this->request->post['shipping_boxnow_weight_value'])) {
			$data['shipping_boxnow_weight_value'] = $this->request->post['shipping_boxnow_weight_value'];
		} else {
			$weight_values = $this->config->get('shipping_boxnow_weight_value');
			
			if (isset($weight_values)) {
				foreach ($weight_values as $weight_value) {
					$data['shipping_boxnow_weight_value'][] = array(
						'from' => number_format($weight_value['from'], 2, '.', ''),
						'to' => number_format($weight_value['to'], 2, '.', ''),
						'price' => number_format($weight_value['price'], 2, '.', '')
					);
				}
			}
		}
		
		// Categories
		$this->load->model('catalog/category');
		$data['oc_categories'] = $this->model_catalog_category->getCategories();

		if (isset($this->request->post['shipping_boxnow_categories'])) {
			$data['shipping_boxnow_categories'] = $this->request->post['shipping_boxnow_categories'];
		} else {
			$data['shipping_boxnow_categories'] = $this->config->get('shipping_boxnow_categories');
			if (!is_array($data['shipping_boxnow_categories'])) {
				$data['shipping_boxnow_categories'] = array();
			}
		}

		$this->load->model('setting/extension');

		// Payment
		$files = glob(DIR_APPLICATION . 'controller/extension/payment/*.php');
		
		$data['payment_modules'] = array();
		
		if ($files) {
			foreach ($files as $file) {
				$extension = basename($file, '.php');

				if ($this->config->get('payment_' . $extension . '_status')) {
					$this->load->language('extension/payment/' . $extension);

					$data['payment_modules'][] = array(
						'name'		=> $this->language->get('heading_title'),
						'code'		=> $extension
					);
				}
			}
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/shipping/boxnow', $data));
	}
	
	public function report() {
		
		$this->load->language('extension/shipping/boxnow');
		$this->load->language('sale/order');
		
		$this->load->model('extension/shipping/boxnow');
		$this->load->model('sale/order');

		$this->document->setTitle($this->language->get('heading_title_report'));

		$this->load->model('setting/setting');
		
		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$url = '';
		
		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}		
		
		$data['orders'] = array();

		$filter_data = array(
			'start'                  => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'                  => $this->config->get('config_limit_admin')
		);
		
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title_report'),
			'href' => $this->url->link('extension/shipping/boxnow/report', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$order_total = $this->model_extension_shipping_boxnow->getBoxNowTotalOrders($filter_data);

		$results = $this->model_extension_shipping_boxnow->getBoxNowOrders($filter_data);

		foreach ($results as $result) {
			
			$boxnow_info = $this->model_extension_shipping_boxnow->getBoxNowStatus($result['order_id']);
			
			if($boxnow_info) {
				$boxnow_request_id 		= $boxnow_info['request_id'];
				$boxnow_parcels 		= json_decode($boxnow_info['parcels'],TRUE);
				$boxnow_status_message	= $boxnow_info['status_message'];
				$boxnow_locker_id		= $boxnow_info['locker_id'];
				$boxnow_status			= $boxnow_info['status'];
			} else {
				$boxnow_request_id 		= '';
				$boxnow_parcels 		= '';
				$boxnow_status_message	= '';
				$boxnow_locker_id		= '';
				$boxnow_status			= '';
			}
			
			$order_total_products 	= 0;
			$order_products 		= $this->model_sale_order->getOrderProducts($result['order_id']);
			
			foreach($order_products as $order_product) {
				$order_total_products += $order_product['quantity'];
			}
			
			$data['orders'][] = array(
				'order_id'      		=> $result['order_id'],
				'customer'      		=> $result['customer'],
				'order_status'  		=> $result['order_status'] ? $result['order_status'] : $this->language->get('text_missing'),
				'total'         		=> $this->currency->format($result['total'], $result['currency_code'], $result['currency_value']),
				'date_added'    		=> date($this->language->get('date_format_short'), strtotime($result['date_added'])),
				'date_modified' 		=> date($this->language->get('date_format_short'), strtotime($result['date_modified'])),
				'shipping_code' 		=> $result['shipping_code'],
				'products' 				=> $order_total_products,
				'boxnow_request_id' 	=> $boxnow_request_id,
				'boxnow_parcels' 		=> $boxnow_parcels,
				'boxnow_status_message' => $boxnow_status_message,
				'boxnow_locker_id' 		=> $boxnow_locker_id,
				'boxnow_status' 		=> $boxnow_status,
				'$boxnow_status_message'=> $boxnow_status_message,
				'boxnow_submit' 		=>  $this->url->link('extension/shipping/boxnow/deliveryRequests', 'user_token=' . $this->session->data['user_token'].'&order_id='.$result['order_id'], true),
				'boxnow_cancel' 		=>  $this->url->link('extension/shipping/boxnow/cancelDelivery', 'user_token=' . $this->session->data['user_token'].'&order_id='.$result['order_id'], true),
				'view'          		=> $this->url->link('sale/order/info', 'user_token=' . $this->session->data['user_token'] . '&order_id=' . $result['order_id'].'&quantity=1'. $url, true)
			);
		}

		$warehouse_number = $this->config->get('shipping_boxnow_warehouse_number');
		$warehouse_number = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $warehouse_number)));
		$warehouse_number_array = [];
		foreach($warehouse_number as $row) {
			$parts = array_map('trim', explode(':', $row));
			$warehouse_number_array[$parts[0]] = isset($parts[1]) ? $parts[1] : 'Warehouse #'.$parts[0];
		}
		$data['warehouse_number'] = $warehouse_number_array;

		$data['partner_id'] = $this->config->get('shipping_boxnow_partner_id');
		
		$url = '';
		
		$pagination = new Pagination();
		$pagination->total = $order_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('extension/shipping/boxnow/report', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($order_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($order_total - $this->config->get('config_limit_admin'))) ? $order_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $order_total, ceil($order_total / $this->config->get('config_limit_admin')));

		$data['user_token'] = $this->session->data['user_token'];
		
		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}
		
		if (isset($this->session->data['error'])) {
			$data['error'] = $this->session->data['error'];

			unset($this->session->data['error']);
		} else {
			$data['error'] = '';
		}
		
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');
		
		$this->response->setOutput($this->load->view('extension/shipping/boxnow_list', $data));
	}
	
	public function deliveryRequests() {
		if (isset($this->request->get['order_id']) && $this->request->get['order_id']) {
			
			$this->load->language('extension/shipping/boxnow');
			$this->load->model('sale/order');
			$this->load->model('extension/shipping/boxnow');
			
			$order = $this->model_sale_order->getOrder( $this->request->get['order_id'] );
			$boxnow_data = $this->model_extension_shipping_boxnow->getBoxNowStatus( $this->request->get['order_id'] );
			
			$quantity = 1;
			
			if( isset($this->request->get['quantity']) && $this->request->get['quantity'] > 1 ) {
				$quantity = $this->request->get['quantity'];
			};

			$totalWeight = $this->model_extension_shipping_boxnow->getOrderWeight($this->request->get['order_id']);			
			$weightPerItem = $totalWeight / $quantity; // Assuming $totalWeight holds the total weight of the order

			$locker_id =$this->request->get['locker_id'];
			if (!$locker_id) $locker_id = $boxnow_data['locker_id'];
			$warehouse_number = $this->request->get['warehouse_number'];
			if (!$warehouse_number) {
				$warehouse_number = $this->config->get('shipping_boxnow_warehouse_number');
				$warehouse_number = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $warehouse_number)));
				$warehouse_number_array = [];
				foreach($warehouse_number as $row) {
					$parts = array_map('trim', explode(':', $row));
					$warehouse_number_array[$parts[0]] = isset($parts[1]) ? $parts[1] : 'Warehouse #'.$parts[0];
				}
				$warehouse_number = reset(array_keys($warehouse_number_array));
			}
			
			$curl = curl_init();		
					
			curl_setopt_array($curl, array(
				CURLOPT_URL => $this->config->get('shipping_boxnow_api_url').'/api/v1/auth-sessions',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS =>'{
					"grant_type": "client_credentials",
					"client_id": "'.$this->config->get('shipping_boxnow_client_id').'",
					"client_secret": "'.$this->config->get('shipping_boxnow_client_secret').'"
				}',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				),
			));

			// Get API response
			$response = curl_exec($curl);
			
			curl_close($curl);

			// Decode API response
			$json = json_decode($response, true);

			// Initiate Delivery Request CURL
			$post = curl_init();

			// Pass bearer token
			$authorization = "Authorization: Bearer " . $json['access_token'];
			
			// Compartment size: 1=Small, 2=Medium, 3=Large
			$compartment_size = isset($this->request->get['compartment_size']) ? (int)$this->request->get['compartment_size'] : 3;
			if (!in_array($compartment_size, array(1, 2, 3))) $compartment_size = 3;

			// Set the Number of Vouchers relative to the quantity selected by user
			$items = array();
			$x = 1;
			while($x <= $quantity) {
			  $items[] = array(
				"value"				=> number_format(0, 2, '.', ''),
				"weight" 			=> $weightPerItem,
				"compartmentSize"	=> $compartment_size,
			  );
			  $x++;
			}
			
            $phone = $order['telephone'];
            
            $re = '/^(?:\+?359|0)?/m';
            $str = $phone;
            $subst = '+359';
        
            $phone_box = preg_replace($re, $subst, $str);

			$cod = false;
			if ($order['payment_code'] == 'cod') $cod = true;

			// Create a JSON with all necessary fields
			$data = array(
				"orderNumber" 			=> $order['order_id'],
				"invoiceValue" 			=> number_format($order['total'], 2, '.', ''),
				"paymentMode" 			=> $cod ? "cod" : "prepaid",
				"amountToBeCollected" 	=> number_format($order['total'], 2, '.', ''),
				"allowReturn" 			=> true,
				"origin" 				=> array (
					"contactName" 	=> $this->config->get('shipping_boxnow_partner_name'),
					"contactEmail" 	=> $this->config->get('shipping_boxnow_partner_email'),
					"contactNumber" => $this->config->get('shipping_boxnow_partner_phone'),
					"locationId" 	=> $warehouse_number,
				),
				"destination" 	=> array (
					"contactNumber" => $phone_box,
					"contactEmail" 	=> $order['email'],
					"contactName" 	=> $order['shipping_firstname'].' '.$order['shipping_lastname'],
					"locationId" 	=> $locker_id,
				),
				"items" => $items
			);

			// Create JSON
			$data_json = json_encode($data);
			 
			// Prepare CURL for delivery request
			curl_setopt_array($post, array(
				CURLOPT_URL => $this->config->get('shipping_boxnow_api_url').'/api/v1/delivery-requests',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_HTTPHEADER => array(
					$authorization,
					"Content-Type: application/json",
					"Content-Length:" . strlen($data_json)
				),
				CURLOPT_POSTFIELDS => $data_json
			));

			//
			$response = curl_exec($post);
			curl_close($post);
			
			if(isset($response) && $response) {
				$response_data = JSON_DECODE($response,TRUE);
				if( !isset($response_data['status']) && isset($response_data['id']) ) {
					$response_data['status_id'] 			= 1;
					$response_data['status_message'] 		= NULL;
					$response_data['locker_id'] 	    	= $locker_id;
					$response_delivery = $this->model_extension_shipping_boxnow->updateRequest($order, $response_data);
					$this->session->data['success'] = $this->language->get('text_voucher_status_success');
				} else {
					
					$error_codes = [
						'P400' => 'Заявка с грешни данни. Информацията изпратена от Вас не може да бъде валидирана.',
						'P401' => 'Заявка с грешна начална точка на пратката. Уверете се, че ползвате валиден ID на локацията, от която BOX NOW ще вземе пратката.',
						'P402' => 'Невалидна крайна дестинация! Уверете се, че използвате правилното ID на локацията (Номер на BOX NOW автомат) и че подадените данни са коректни.',
						'P403' => 'Не Ви е позволено да ползвате доставки от типа (Всеки Автомат към същия автомат) AnyAPM - SameAPM. Обърнете се към техническата поддръжка, ако считате, че това е невярно',
						'P404' => 'Невалиден CSV импорт. Вижте съдържанието на грешката за повече информация.',
						'P405' => 'Невалиден телефонен номер. Проверете дали изпращате телефон в подходящ интернационален формат, пример: +359 xx xxx xxxx.',
						'P406' => 'Невалиден размер. Уверете се, че в заявката си изпращате някой от необходимите размери 1, 2 или 3 (Малък, Среден или Голям). Размерът е задължителна опция, особено когато изпращате от дадена машина директно.',
						'P407' => 'Невалиден код за държавата. Уверете се, че изпращате коректен код за държава във формат по ISO 3166-1alpha-2. Пример: BG',
						'P408' => 'Невалидна стойност на поръчката – сума, която да бъде събрана по наложения платеж. Уверете се, че Вашата поръчка е в допустимите граници, между 0 и 5000',
						'P409' => 'Невалидна референция на партньора. Уверете се, че реферирате валидно ID на партньор.',
						'P410' => 'Конфликт в номера на поръчката. Опитвате се да направите заявка за доставка за ID на поръчката, което е било използвано и/или сте генерирали товарителница за тази поръчка вече. Моля използвайте друго ID за поръчката.',
						'P411' => 'Вие не можете да използвате „наложен платеж“ като тип за плащане. Използвайте друг тип плащане или се свържете с нашият екип по поддръжка.',
						'P412' => 'Вие не можете да създадете заявка за връщане на пратка. Свържете се с нашата поддръжка, ако считате това за невярно.',
						'P420' => 'Не е възможно отказването на пратката. Типа пратки, които можете да откажете са от тип: „new“, „undelivered“. Пратки, които не можете да откажете са в състояние „returned“ или „lost“. Уверете се, че пратката е в процес по доставка и опитайте отново. ',
						'P430' => 'Тази пратка не е в готовност за AnyAPM потвърждение. Най-вероятно пратката е потвърдена за доставка. Обърнете се към поддръжката, ако считате това за невярно.',
					];
					
					$response_data['id'] 				= 0;
					$response_data['status_id'] 		= 2;
					$response_data['parcels'] 			= array();
					$response_data['status_message'] 	= sprintf('Voucher was not created (Error Code: %s). '.(!empty($error_codes[$response_data['code']]) ? $error_codes[$response_data['code']] : 'Можете да се свържете с нас на <a href="mailto:integrationsupport@boxnow.bg">integrationsupport@boxnow.bg</a>'), $response_data['code']);
					$response_delivery = $this->model_extension_shipping_boxnow->updateRequest($order, $response_data);
					$this->session->data['error'] 	= $response_data['status_message'];
				};
			};
	
			$this->response->redirect($this->url->link('extension/shipping/boxnow/report', 'user_token=' . $this->session->data['user_token'], true));
		}	
	}
	
	public function cancelDelivery() {
		if (isset($this->request->get['order_id']) && $this->request->get['order_id']) {

			$this->load->language('extension/shipping/boxnow');
			$this->load->model('extension/shipping/boxnow');

			$order_id    = (int)$this->request->get['order_id'];
			$boxnow_data = $this->model_extension_shipping_boxnow->getBoxNowStatus($order_id);

			if ($boxnow_data && !empty($boxnow_data['parcels'])) {
				$parcels = json_decode($boxnow_data['parcels'], true);

				// Auth
				$curl = curl_init();
				curl_setopt_array($curl, array(
					CURLOPT_URL            => $this->config->get('shipping_boxnow_api_url').'/api/v1/auth-sessions',
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING       => '',
					CURLOPT_MAXREDIRS      => 10,
					CURLOPT_TIMEOUT        => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST  => 'POST',
					CURLOPT_POSTFIELDS     => '{"grant_type":"client_credentials","client_id":"'.$this->config->get('shipping_boxnow_client_id').'","client_secret":"'.$this->config->get('shipping_boxnow_client_secret').'"}',
					CURLOPT_HTTPHEADER     => array('Content-Type: application/json'),
				));
				$auth_response = curl_exec($curl);
				curl_close($curl);
				$auth_json     = json_decode($auth_response, true);
				$authorization = 'Authorization: Bearer ' . $auth_json['access_token'];

				$all_cancelled = true;
				if (is_array($parcels)) {
					foreach ($parcels as $parcel) {
						$curl = curl_init();
						curl_setopt_array($curl, array(
							CURLOPT_URL            => $this->config->get('shipping_boxnow_api_url').'/api/v1/parcels/'.$parcel['id'].':cancel',
							CURLOPT_RETURNTRANSFER => true,
							CURLOPT_ENCODING       => '',
							CURLOPT_MAXREDIRS      => 10,
							CURLOPT_TIMEOUT        => 0,
							CURLOPT_FOLLOWLOCATION => true,
							CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
							CURLOPT_CUSTOMREQUEST  => 'POST',
							CURLOPT_POSTFIELDS     => '{}',
							CURLOPT_HTTPHEADER     => array($authorization, 'Content-Type: application/json'),
						));
						$cancel_response = curl_exec($curl);
						curl_close($curl);

						if (!empty($cancel_response)) {
							$cancel_data = json_decode($cancel_response, true);
							if (isset($cancel_data['success']) && $cancel_data['success'] !== true) {
								$all_cancelled = false;
							}
						}
					}
				}

				if ($all_cancelled) {
					$this->model_extension_shipping_boxnow->cancelRequest($order_id);
					$this->session->data['success'] = $this->language->get('text_voucher_cancel_success');
				} else {
					$this->session->data['error'] = $this->language->get('text_voucher_cancel_error');
				}
			}

			$this->response->redirect($this->url->link('extension/shipping/boxnow/report', 'user_token=' . $this->session->data['user_token'], true));
		}
	}

	public function getParcel() {
		
		$curl = curl_init();		
				
		curl_setopt_array($curl, array(
			CURLOPT_URL => $this->config->get('shipping_boxnow_api_url').'/api/v1/auth-sessions',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>'{
				"grant_type": "client_credentials",
				"client_id": "'.$this->config->get('shipping_boxnow_client_id').'",
				"client_secret": "'.$this->config->get('shipping_boxnow_client_secret').'"
			}',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
		));

		// Get API response
		$response = curl_exec($curl);
		
		curl_close($curl);

		// Decode API response
		$json = json_decode($response, true);

		// Initiate Delivery Request CURL
		$post = curl_init();

		// Pass bearer token
		$authorization = "Authorization: Bearer " . $json['access_token'];
		
		$parcel_id = '';
		if(isset($this->request->get['parcel_id']) && $this->request->get['parcel_id'] ) {
			$parcel_id = $this->request->get['parcel_id'];
		};
		
		header("Content-type:application/pdf");
		header("Content-Disposition:attachment;filename=".$parcel_id.".pdf");			

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => $this->config->get('shipping_boxnow_api_url').'/api/v1/parcels/'.$parcel_id.'/label.pdf',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				$authorization,
				"Content-Type: application/pdf"
			),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		echo $response;
	}	
	
	public function install() {
		$this->load->model('extension/shipping/boxnow');

		$this->model_extension_shipping_boxnow->install();
	}	
	
	public function uninstall() {
		$this->load->model('extension/shipping/boxnow');

		$this->model_extension_shipping_boxnow->uninstall();
	}	

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/shipping/boxnow')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}