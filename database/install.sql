SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `pz_admin`;
CREATE TABLE `pz_admin` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL DEFAULT '' COMMENT '登录账号',
  `password` varchar(100) NOT NULL DEFAULT '' COMMENT '密码(加密)',
  `nickname` varchar(50) NOT NULL DEFAULT '管理员',
  `avatar` varchar(255) NOT NULL DEFAULT '',
  `role_id` int NOT NULL DEFAULT 1 COMMENT '角色ID',
  `status` tinyint NOT NULL DEFAULT 1 COMMENT '1正常 0禁用',
  `last_login_time` datetime DEFAULT NULL,
  `last_login_ip` varchar(50) NOT NULL DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='平台管理员';
DROP TABLE IF EXISTS `pz_member`;
CREATE TABLE `pz_member` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `openid` varchar(64) DEFAULT '',
  `unionid` varchar(64) DEFAULT '',
  `mobile` varchar(32) DEFAULT '',
  `mobile_hash` varchar(64) DEFAULT '',
  `nickname` varchar(100) DEFAULT '陪诊用户',
  `avatar` varchar(255) DEFAULT '',
  `gender` tinyint NOT NULL DEFAULT 0 COMMENT '0未知1男2女',
  `real_name` varchar(100) DEFAULT '',
  `id_card` varchar(255) DEFAULT '',
  `real_status` tinyint NOT NULL DEFAULT 0 COMMENT '0未实名1已实名',
  `vip_level` int NOT NULL DEFAULT 0,
  `vip_expire_time` datetime DEFAULT NULL,
  `balance` bigint NOT NULL DEFAULT 0 COMMENT '余额(分)',
  `status` tinyint NOT NULL DEFAULT 1,
  `register_channel` varchar(30) DEFAULT 'h5',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_openid` (`openid`),
  KEY `idx_status_create` (`status`,`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='普通用户';
DROP TABLE IF EXISTS `pz_member_level`;
CREATE TABLE `pz_member_level` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL DEFAULT '',
  `level` int NOT NULL DEFAULT 1,
  `price` bigint NOT NULL DEFAULT 0 COMMENT '分',
  `duration_days` int NOT NULL DEFAULT 30,
  `benefits_json` text,
  `status` tinyint NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='会员等级';
DROP TABLE IF EXISTS `pz_merchant`;
CREATE TABLE `pz_merchant` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `merchant_no` varchar(30) DEFAULT '',
  `name` varchar(100) DEFAULT '',
  `contact_name` varchar(50) DEFAULT '',
  `contact_mobile` varchar(32) DEFAULT '',
  `city_code` varchar(20) DEFAULT '',
  `address` varchar(255) DEFAULT '',
  `business_license` varchar(255) DEFAULT '',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '0待审核1正常2冻结',
  `commission_rate` int NOT NULL DEFAULT 100000 COMMENT '平台抽成(百万分比)',
  `settlement_cycle` tinyint NOT NULL DEFAULT 1 COMMENT '1日结2周结3月结',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='商户';
DROP TABLE IF EXISTS `pz_companion`;
CREATE TABLE `pz_companion` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint NOT NULL DEFAULT 0,
  `merchant_id` bigint NOT NULL DEFAULT 0,
  `companion_no` varchar(30) DEFAULT '',
  `real_name` varchar(50) DEFAULT '',
  `mobile` varchar(32) DEFAULT '',
  `id_card` varchar(255) DEFAULT '',
  `city_code` varchar(20) DEFAULT '',
  `service_types` text COMMENT '可服务类型JSON',
  `hospitals` text COMMENT '常驻医院JSON',
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '0待审核1在线2忙碌3离线4禁用',
  `audit_status` tinyint NOT NULL DEFAULT 0 COMMENT '0待审核1通过2拒绝',
  `score` decimal(3,2) NOT NULL DEFAULT 5.00,
  `service_count` int NOT NULL DEFAULT 0,
  `current_order_count` int NOT NULL DEFAULT 0,
  `max_order_count` int NOT NULL DEFAULT 3,
  `longitude` decimal(10,6) DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `last_location_time` datetime DEFAULT NULL,
  `last_online_time` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT '',
  `intro` varchar(500) DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_dispatch` (`city_code`,`status`,`audit_status`),
  KEY `idx_merchant` (`merchant_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='陪诊员';
DROP TABLE IF EXISTS `pz_hospital`;
CREATE TABLE `pz_hospital` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '',
  `alias` varchar(100) DEFAULT '',
  `city_code` varchar(20) DEFAULT '',
  `district_code` varchar(20) DEFAULT '',
  `address` varchar(255) DEFAULT '',
  `longitude` decimal(10,6) DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `level` varchar(20) DEFAULT '' COMMENT '医院等级',
  `contact_phone` varchar(32) DEFAULT '',
  `status` tinyint NOT NULL DEFAULT 1,
  `sort` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='医院';
DROP TABLE IF EXISTS `pz_hospital_department`;
CREATE TABLE `pz_hospital_department` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `hospital_id` bigint NOT NULL DEFAULT 0,
  `name` varchar(50) NOT NULL DEFAULT '',
  `code` varchar(30) DEFAULT '',
  `sort` int NOT NULL DEFAULT 0,
  `status` tinyint NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_hospital` (`hospital_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='科室';
DROP TABLE IF EXISTS `pz_service_category`;
CREATE TABLE `pz_service_category` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` int NOT NULL DEFAULT 0,
  `name` varchar(50) NOT NULL DEFAULT '',
  `code` varchar(30) DEFAULT '',
  `icon` varchar(255) DEFAULT '',
  `sort` int NOT NULL DEFAULT 0,
  `status` tinyint NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='服务分类';
DROP TABLE IF EXISTS `pz_service_product`;
CREATE TABLE `pz_service_product` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL DEFAULT 0,
  `merchant_id` bigint NOT NULL DEFAULT 0,
  `name` varchar(100) NOT NULL DEFAULT '',
  `subtitle` varchar(255) DEFAULT '',
  `city_code` varchar(20) DEFAULT '',
  `pricing_mode` tinyint NOT NULL DEFAULT 1 COMMENT '1固定价2时长价3距离价4阶梯价',
  `base_price` bigint NOT NULL DEFAULT 0 COMMENT '基础价(分)',
  `unit_price` bigint NOT NULL DEFAULT 0 COMMENT '单位价(分)',
  `unit_name` varchar(20) DEFAULT '小时',
  `min_duration` int NOT NULL DEFAULT 30,
  `max_duration` int NOT NULL DEFAULT 480,
  `service_notice` text,
  `commission_rate` int NOT NULL DEFAULT 100000,
  `sort` int NOT NULL DEFAULT 0,
  `status` tinyint NOT NULL DEFAULT 1,
  `service_type` varchar(30) DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='服务商品';
DROP TABLE IF EXISTS `pz_order`;
CREATE TABLE `pz_order` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_no` varchar(40) NOT NULL DEFAULT '',
  `user_id` bigint NOT NULL DEFAULT 0,
  `merchant_id` bigint NOT NULL DEFAULT 0,
  `companion_id` bigint NOT NULL DEFAULT 0,
  `product_id` bigint NOT NULL DEFAULT 0,
  `service_type` varchar(30) DEFAULT '',
  `city_code` varchar(20) DEFAULT '',
  `hospital_id` bigint NOT NULL DEFAULT 0,
  `department_id` bigint NOT NULL DEFAULT 0,
  `patient_name` varchar(100) DEFAULT '',
  `patient_mobile` varchar(32) DEFAULT '',
  `appointment_time` datetime DEFAULT NULL,
  `service_duration` int NOT NULL DEFAULT 60 COMMENT '分钟',
  `amount` bigint NOT NULL DEFAULT 0 COMMENT '订单总额(分)',
  `discount_amount` bigint NOT NULL DEFAULT 0,
  `payable_amount` bigint NOT NULL DEFAULT 0,
  `refund_amount` bigint NOT NULL DEFAULT 0,
  `status` int NOT NULL DEFAULT 10 COMMENT '订单状态',
  `pay_status` tinyint NOT NULL DEFAULT 0 COMMENT '0未支付1支付中2成功3失败4部分退款5全额退款',
  `dispatch_status` tinyint NOT NULL DEFAULT 0,
  `source` varchar(20) DEFAULT 'h5',
  `remark` varchar(500) DEFAULT '',
  `version` int NOT NULL DEFAULT 1,
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_order_no` (`order_no`),
  KEY `idx_user` (`user_id`,`create_time`),
  KEY `idx_merchant_status` (`merchant_id`,`status`),
  KEY `idx_companion_status` (`companion_id`,`status`),
  KEY `idx_dispatch` (`city_code`,`status`,`dispatch_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单主表';
DROP TABLE IF EXISTS `pz_order_extend`;
CREATE TABLE `pz_order_extend` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `service_type` varchar(30) DEFAULT '',
  `disease_desc` text,
  `medical_history` text,
  `has_registration` tinyint NOT NULL DEFAULT 0,
  `doctor_name` varchar(50) DEFAULT '',
  `check_items` text,
  `medicine_list` text,
  `pickup_address` varchar(255) DEFAULT '',
  `delivery_address` varchar(255) DEFAULT '',
  `distance` int NOT NULL DEFAULT 0 COMMENT '米',
  `consent_status` tinyint NOT NULL DEFAULT 0,
  `recording_consent` tinyint NOT NULL DEFAULT 0,
  `extend_json` text,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单扩展';
DROP TABLE IF EXISTS `pz_order_status_log`;
CREATE TABLE `pz_order_status_log` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `from_status` int NOT NULL DEFAULT 0,
  `to_status` int NOT NULL DEFAULT 0,
  `operator_type` varchar(20) DEFAULT '',
  `operator_id` bigint NOT NULL DEFAULT 0,
  `remark` varchar(500) DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单状态日志';
DROP TABLE IF EXISTS `pz_order_file`;
CREATE TABLE `pz_order_file` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `file_type` varchar(30) DEFAULT '',
  `file_name` varchar(255) DEFAULT '',
  `file_key` varchar(255) DEFAULT '',
  `file_size` bigint NOT NULL DEFAULT 0,
  `mime_type` varchar(50) DEFAULT '',
  `sha256` varchar(64) DEFAULT '',
  `upload_user_id` bigint NOT NULL DEFAULT 0,
  `audit_status` tinyint NOT NULL DEFAULT 0,
  `expire_time` datetime DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='订单资料';
DROP TABLE IF EXISTS `pz_dispatch_record`;
CREATE TABLE `pz_dispatch_record` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `companion_id` bigint NOT NULL DEFAULT 0,
  `dispatch_mode` varchar(20) DEFAULT 'manual',
  `score` decimal(5,2) NOT NULL DEFAULT 0,
  `distance` int NOT NULL DEFAULT 0,
  `status` tinyint NOT NULL DEFAULT 0 COMMENT '0推送1接单2拒绝3超时4取消',
  `push_time` datetime DEFAULT NULL,
  `respond_time` datetime DEFAULT NULL,
  `expire_time` datetime DEFAULT NULL,
  `reject_reason` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`),
  KEY `idx_companion` (`companion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='派单记录';
DROP TABLE IF EXISTS `pz_order_service_record`;
CREATE TABLE `pz_order_service_record` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `companion_id` bigint NOT NULL DEFAULT 0,
  `action_type` varchar(30) DEFAULT '',
  `content` varchar(500) DEFAULT '',
  `longitude` decimal(10,6) DEFAULT NULL,
  `latitude` decimal(10,6) DEFAULT NULL,
  `file_key` varchar(255) DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='服务过程记录';
DROP TABLE IF EXISTS `pz_payment_transaction`;
CREATE TABLE `pz_payment_transaction` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_no` varchar(40) NOT NULL DEFAULT '',
  `order_id` bigint NOT NULL DEFAULT 0,
  `user_id` bigint NOT NULL DEFAULT 0,
  `channel` varchar(20) DEFAULT 'wechat',
  `amount` bigint NOT NULL DEFAULT 0,
  `status` tinyint NOT NULL DEFAULT 0,
  `third_party_no` varchar(64) DEFAULT '',
  `notify_content` text,
  `paid_time` datetime DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_payment_no` (`payment_no`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='支付流水';
DROP TABLE IF EXISTS `pz_refund_order`;
CREATE TABLE `pz_refund_order` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `refund_no` varchar(40) NOT NULL DEFAULT '',
  `order_id` bigint NOT NULL DEFAULT 0,
  `payment_id` bigint NOT NULL DEFAULT 0,
  `refund_amount` bigint NOT NULL DEFAULT 0,
  `reason` varchar(500) DEFAULT '',
  `audit_status` tinyint NOT NULL DEFAULT 0,
  `refund_status` tinyint NOT NULL DEFAULT 0,
  `third_party_refund_no` varchar(64) DEFAULT '',
  `apply_time` datetime DEFAULT NULL,
  `finish_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_refund_no` (`refund_no`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='退款单';
DROP TABLE IF EXISTS `pz_companion_account`;
CREATE TABLE `pz_companion_account` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `companion_id` bigint NOT NULL DEFAULT 0,
  `balance` bigint NOT NULL DEFAULT 0,
  `frozen_amount` bigint NOT NULL DEFAULT 0,
  `total_income` bigint NOT NULL DEFAULT 0,
  `total_withdraw` bigint NOT NULL DEFAULT 0,
  `version` int NOT NULL DEFAULT 1,
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_companion` (`companion_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='陪诊员账户';
DROP TABLE IF EXISTS `pz_account_ledger`;
CREATE TABLE `pz_account_ledger` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `account_type` varchar(20) DEFAULT 'companion',
  `account_id` bigint NOT NULL DEFAULT 0,
  `change_type` varchar(30) DEFAULT '',
  `direction` tinyint NOT NULL DEFAULT 1 COMMENT '1收入2支出',
  `amount` bigint NOT NULL DEFAULT 0,
  `before_balance` bigint NOT NULL DEFAULT 0,
  `after_balance` bigint NOT NULL DEFAULT 0,
  `relation_no` varchar(40) DEFAULT '',
  `remark` varchar(255) DEFAULT '',
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_account` (`account_type`,`account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='资金流水';
DROP TABLE IF EXISTS `pz_withdraw_order`;
CREATE TABLE `pz_withdraw_order` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `withdraw_no` varchar(40) NOT NULL DEFAULT '',
  `account_type` varchar(20) DEFAULT 'companion',
  `account_id` bigint NOT NULL DEFAULT 0,
  `amount` bigint NOT NULL DEFAULT 0,
  `fee` bigint NOT NULL DEFAULT 0,
  `channel` varchar(20) DEFAULT 'wechat',
  `account_info` varchar(255) DEFAULT '',
  `audit_status` tinyint NOT NULL DEFAULT 0 COMMENT '0待审核1通过2拒绝',
  `pay_status` tinyint NOT NULL DEFAULT 0 COMMENT '0待打款1已打款2失败',
  `apply_time` datetime DEFAULT NULL,
  `finish_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_withdraw_no` (`withdraw_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='提现单';
DROP TABLE IF EXISTS `pz_order_evaluate`;
CREATE TABLE `pz_order_evaluate` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL DEFAULT 0,
  `user_id` bigint NOT NULL DEFAULT 0,
  `companion_id` bigint NOT NULL DEFAULT 0,
  `score` tinyint NOT NULL DEFAULT 5,
  `tags` text,
  `content` varchar(500) DEFAULT '',
  `images` text,
  `reply` varchar(500) DEFAULT '',
  `status` tinyint NOT NULL DEFAULT 1,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='评价';
DROP TABLE IF EXISTS `pz_message`;
CREATE TABLE `pz_message` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `receiver_type` varchar(20) DEFAULT 'member',
  `receiver_id` bigint NOT NULL DEFAULT 0,
  `message_type` varchar(20) DEFAULT 'system',
  `title` varchar(100) DEFAULT '',
  `content` varchar(500) DEFAULT '',
  `relation_id` bigint NOT NULL DEFAULT 0,
  `read_status` tinyint NOT NULL DEFAULT 0,
  `send_status` tinyint NOT NULL DEFAULT 1,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_receiver` (`receiver_type`,`receiver_id`,`read_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='消息通知';
DROP TABLE IF EXISTS `pz_system_config`;
CREATE TABLE `pz_system_config` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `group_name` varchar(30) DEFAULT 'basic',
  `config_key` varchar(50) NOT NULL DEFAULT '',
  `config_value` text,
  `remark` varchar(255) DEFAULT '',
  `update_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统配置';
INSERT INTO `pz_admin` (`username`,`password`,`nickname`,`role_id`,`status`,`create_time`) VALUES
('admin','$2y$10$R6xUq0p2kQnVrW8mY3hZeuL9bKcDfGhJkMnPqRsTuVwXyZ0123456','平台管理员',1,1,NOW());
INSERT INTO `pz_member_level` (`name`,`level`,`price`,`duration_days`,`benefits_json`,`status`) VALUES
('普通会员',1,0,0,'[]',1),
('银卡会员',2,9900,30,'["dispatch_priority","service_discount"]',1),
('金卡会员',3,19900,30,'["dispatch_priority","service_discount","exclusive_customer_service"]',1);
INSERT INTO `pz_service_category` (`id`,`parent_id`,`name`,`code`,`icon`,`sort`,`status`) VALUES
(1,0,'全程陪诊','full_escort','icon-peizhen',1,1),
(2,0,'预约挂号','registration','icon-guahao',2,1),
(3,0,'排队检查','inspection_queue','icon-paidui',3,1),
(4,0,'缴费代办','payment_agent','icon-jiaofei',4,1),
(5,0,'买药取送','medicine_delivery','icon-yaoping',5,1),
(6,0,'跑腿到家','errand_delivery','icon-paotui',6,1),
(7,0,'VIP服务','vip_service','icon-vip',7,1),
(8,0,'代问诊','consultation_agent','icon-wenzhen',8,1);
INSERT INTO `pz_hospital` (`name`,`alias`,`city_code`,`address`,`level`,`contact_phone`,`sort`,`status`) VALUES
('北京协和医院','协和医院','110100','东城区帅府园一号','三级甲等','010-69156114',1,1),
('北京大学第一医院','北大医院','110100','西城区西什库大街8号','三级甲等','010-83572211',2,1),
('首都医科大学附属北京同仁医院','同仁医院','110100','东城区东交民巷1号','三级甲等','010-58266699',3,1),
('复旦大学附属中山医院','中山医院','310100','徐汇区枫林路180号','三级甲等','021-64041990',4,1),
('上海市第一人民医院','市一医院','310100','虹口区武进路85号','三级甲等','021-63240090',5,1);
INSERT INTO `pz_hospital_department` (`hospital_id`,`name`,`code`,`sort`,`status`) VALUES
(1,'普通内科','internal',1,1),(1,'儿科','pediatrics',2,1),(1,'皮肤科','dermatology',3,1),
(1,'骨科','orthopedics',4,1),(1,'妇科','gynecology',5,1),(1,'外科','surgery',6,1),
(2,'儿科','pediatrics',1,1),(2,'耳鼻喉科','ent',2,1),(2,'口腔科','stomatology',3,1),
(3,'眼科','ophthalmology',1,1),(3,'皮肤科','dermatology',2,1);
INSERT INTO `pz_service_product` (`category_id`,`name`,`subtitle`,`city_code`,`pricing_mode`,`base_price`,`unit_price`,`unit_name`,`min_duration`,`max_duration`,`service_notice`,`service_type`,`sort`,`status`) VALUES
(1,'全程陪诊半天','专业陪诊员陪同就医，协助挂号、候诊、检查、取药','110100',2,8000,3000,'小时',180,480,'陪诊员仅提供就医辅助服务，不提供医疗诊断。','full_escort',1,1),
(1,'全程陪诊全天','全天陪同就医，全程记录医嘱并反馈家属','110100',2,15000,3000,'小时',300,720,'建议提前一天预约。','full_escort',2,1),
(2,'预约挂号代办','代办挂号、专家号代抢，挂号结果同步反馈','110100',1,5000,0,'项',30,120,'号源以医院实际放出为准。','registration',3,1),
(3,'排队检查代办','排队取号、协助检查、等待报告并回传','110100',2,6000,2500,'小时',60,300,'检查报告出具时间以医院为准。','inspection_queue',4,1),
(4,'缴费代办','协助缴费、打印票据、费用明细回传','110100',1,3000,0,'项',30,120,'缴费金额以医院账单为准。','payment_agent',5,1),
(5,'买药取送','代买药、取药并配送到指定地址','110100',3,4000,300,'公里',30,180,'处方药需提供有效处方。','medicine_delivery',6,1),
(6,'跑腿到家','取送物品、代办杂事，按距离计费','110100',3,2000,200,'公里',30,120,'贵重物品请妥善包装并备注。','errand_delivery',7,1),
(8,'代问诊','代为到院问诊、录音记录、医嘱回传与资料回寄','110100',1,12000,0,'项',120,300,'需签署录音授权，陪诊员不提供诊断建议。','consultation_agent',8,1);
INSERT INTO `pz_companion` (`user_id`,`merchant_id`,`companion_no`,`real_name`,`mobile`,`city_code`,`service_types`,`hospitals`,`status`,`audit_status`,`score`,`service_count`,`max_order_count`,`avatar`,`intro`,`create_time`) VALUES
(0,0,'PZ10001','姚晓红','13800000001','110100','["full_escort","consultation_agent"]','[1,2]',1,1,4.90,128,3,'','资深儿科陪诊员，熟悉协和医院就诊流程',NOW()),
(0,0,'PZ10002','胡泽','13800000002','110100','["full_escort","inspection_queue"]','[1,3]',1,1,4.80,96,3,'','内科陪诊经验丰富，耐心细致',NOW()),
(0,0,'PZ10003','卢建新','13800000003','110100','["registration","payment_agent"]','[2]',2,1,4.70,75,2,'','挂号缴费代办熟练',NOW()),
(0,0,'PZ10004','舒惠君','13800000004','310100','["full_escort","medicine_delivery"]','[4,5]',1,1,4.85,88,3,'','上海地区陪诊员',NOW());
INSERT INTO `pz_system_config` (`group_name`,`config_key`,`config_value`,`remark`) VALUES
('basic','site_name','智慧陪诊平台','站点名称'),
('basic','service_phone','400-000-0000','客服电话'),
('dispatch','dispatch_radius','5','派单半径(公里)'),
('dispatch','accept_timeout','120','接单超时(秒)'),
('dispatch','max_rounds','3','最大派单轮次'),
('payment','platform_commission','100000','平台抽成(百万分比)'),
('marketing','new_user_coupon','2000','新人优惠券(分)');
SET FOREIGN_KEY_CHECKS = 1;
