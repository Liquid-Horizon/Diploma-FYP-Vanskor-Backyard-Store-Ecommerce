-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2019 at 02:05 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vanskor`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_ID` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `passwordd` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `username`, `passwordd`) VALUES
(1, 'admin', 'abc123');

-- --------------------------------------------------------

--
-- Table structure for table `item_rating`
--

CREATE TABLE `item_rating` (
  `ratingId` int(11) NOT NULL,
  `itemId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `ratingNumber` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `comments` text COLLATE utf8_unicode_ci NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1 = Block, 0 = Unblock'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `item_rating`
--

INSERT INTO `item_rating` (`ratingId`, `itemId`, `userId`, `ratingNumber`, `title`, `comments`, `created`, `modified`, `status`) VALUES
(4, 12345678, 1234567, 5, ' Vanskor rocks!!', 'I loved how this system is so trustworthy!!', '2019-09-27 16:49:13', '2019-09-27 16:49:13', 1),
(5, 12345678, 1234567, 4, 'nice website', 'very good service', '2019-09-27 17:21:54', '2019-09-27 17:21:54', 1),
(6, 12345678, 1234567, 3, 'nice website', '#1', '2019-09-27 17:24:58', '2019-09-27 17:24:58', 1),
(7, 12345678, 1234567, 3, 'nice', 'nice', '2019-09-27 17:26:33', '2019-09-27 17:26:33', 1),
(8, 12345678, 1234567, 1, 'not good enough', 'unacceptable', '2019-09-27 17:30:48', '2019-09-27 17:30:48', 1),
(9, 12345678, 1234567, 2, 'its ok', 'its not bad', '2019-09-27 17:32:25', '2019-09-27 17:32:25', 1),
(10, 12345678, 1234567, 5, 'great service!', 'very nice', '2019-09-27 17:40:19', '2019-09-27 17:40:19', 1),
(11, 12345678, 1234567, 5, 'ok', 'ok website', '2019-09-27 17:42:42', '2019-09-27 17:42:42', 1),
(12, 12345678, 1234567, 5, 'very nice!!', 'i like how they added the pop up alerts!!', '2019-09-27 20:18:43', '2019-09-27 20:18:43', 1),
(13, 12345678, 1234567, 4, 'nice website', 'ok', '2019-09-30 09:36:16', '2019-09-30 09:36:16', 1),
(14, 12345678, 1234567, 5, 'nice website', 'good', '2019-09-30 10:52:13', '2019-09-30 10:52:13', 1),
(15, 12345678, 1234567, 3, 'wqascwefd', 'ewfewsfweafwe', '2019-09-30 12:15:26', '2019-09-30 12:15:26', 1),
(16, 12345678, 1234567, 5, 'nice website', 'very nice', '2019-09-30 13:23:32', '2019-09-30 13:23:32', 1),
(18, 12345678, 1234567, 5, 'Great website!!', 'I love this website !!', '2019-10-05 20:21:16', '2019-10-05 20:21:16', 1),
(19, 12345678, 1234567, 3, 'nice website', 'ok website', '2019-10-05 20:34:29', '2019-10-05 20:34:29', 1),
(20, 12345678, 1234567, 3, 'nice website', 'not bad', '2019-10-05 20:44:15', '2019-10-05 20:44:15', 1),
(21, 12345678, 1234567, 5, 'nice website', 'i enjoyed it', '2019-10-06 13:08:39', '2019-10-06 13:08:39', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `name` varchar(500) COLLATE utf8_bin NOT NULL,
  `price` double NOT NULL,
  `description` text COLLATE utf8_bin NOT NULL,
  `image` varchar(500) COLLATE utf8_bin NOT NULL,
  `catergory` int(11) NOT NULL,
  `stock` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `name`, `price`, `description`, `image`, `catergory`, `stock`) VALUES
(1, 'Inflatable Outdoor Pool', 99, 'This swimming pool is spacious, a great deluxe item for the whole family to enjoy. Ready for water in 10 minutes, - simply spread out on level ground, inflate the top ring, fill the pool with water, and enjoy the fun! Includes: SUPER-TOUGH laminated PVC sidewalls. \r\nConvenient drain plug that connects to a garden hose so water can be drained away from pool or house area.  New dual suction outlet fittings improve water circulation resulting in better water hygiene and clarity. Filter pump not included. Sturdy Rigid Wall Construction- Built For Play! Make the most of the summer with hours of fun in the garden creating memorable family moments.\r\n', 'img/products img/pool.jpg', 2, 20),
(2, '16-inch Lawn Mower', 199, 'The BLACK+DECKER 1600W 38CM Electric Lawn Mower With bike handle has been designed to be compact and lightweight, giving you optimum control and manoeuvrability. The ergonomic bike handle design provides even weight distribution and improved comfort during application. The high performance blade, delivers 80% better grass collection and greatly improves cutting results. A large 45l collection box enables you to power through the mowing without the frustration of continuously emptying the container.', 'img/products img/lawn.jpg', 1, 20),
(3, '20V Leaf Blower', 382, 'The cordless 18V lithium-ion leaf blower with POWERCOMMAND™ gives you the ultimate control to keep driveways, patios, lawns and flower beds clear of debris without the hassle of cords and extension cables. The POWERCOMMAND™ BOOST feature gives you more power when you need it, at the push of a button. Part of the BLACK+DECKER 18V lithium-ion system. One battery system, endless possibilities.', 'img/products img/leaf.jpg', 1, 20),
(4, 'GMax 50V String Trimmer', 231, 'AFS automatic feed system ensures continual work without bumping or having to stop\r\nGear Drive transmission prevents bogging down\r\nEasy conversion wheeled edging\r\nThe 6.5-Amp motor provides MAXimum performance\r\n Lightweight wheeled base allows you to use your Strimmer like a mower, for easier and consistent cutting over small turfed areas..\r\nAdjustable wheels allow you to easily change the height of cut\r\nLightweight and Portable - Easy to carry and use\r\nClick & Go - String Trimmer simply clicks into the base, enabling easy change from trimming to mowing\r\n3-In-1 offers VERSATILITY - for trimming, edging and mowing', 'img/products img/string.jpg', 1, 20),
(5, 'Lawn Edger', 431, '【Buy more! Save more!!】 If you buy more, you can send me offer~~~\r\n\r\n【Specification】\r\n\r\nMaterial: Stainless steel, ABS, PP, PA66\r\n\r\nColor: Green + Silver\r\n\r\nBattery: 2000MAH lithium battery\r\n\r\nCharging Time: 2 Hours\r\n\r\nNo-load Speed: 13500rpm\r\n\r\nCutting Diameter: 120cm\r\n\r\n【Features】\r\n\r\n? Can trim small branches\r\n\r\n? Rechargeable lawn mower\r\n\r\n? Compact design, easy to carry and store.\r\n\r\n? Efficient and safe, weeding clean and neat.\r\n\r\n? The charging time is short and the usage time is long.\r\n\r\n? Modern gardening tools to easily solve mowing problems\r\n\r\n? Powered by Li-ion Battery, cordless mowing, high efficiency, energy and time saving\r\n\r\n【In order to avoid the heat of the machine, you can take the following measures when using it】\r\n\r\nFirst, choose to cut the grass in the morning or evening when the temperature is not very high; do not cut the machine for a long time, do not wait for the machine to stop and then stop the operation, so the cooling time will be slower, please stop operation slightly during the cutting process;\r\n\r\nSecond, the mowing speed should not be too fast when mowing, otherwise the motor load will be too large;\r\n\r\nThird, when cutting grass, it is strictly forbidden to hit hard objects such as stones. The blade may break or even damage the connecting parts, motor, etc\r\n\r\n【Package included】\r\n\r\n1 x Grass Trimmer\r\n\r\n2 x Steel Blade\r\n\r\n5 x Nylon Blade\r\n\r\n【Notice】\r\n\r\nPlease allow slight deviation of measurement due to manual measurement.\r\n\r\nDue to photographic light, product batches, monitor display differences, etc., it may cause unavoidable chromatic aberration problems, please understand.', 'img/products img/edge.jpg', 1, 20),
(6, 'Dethatcher 2707AC', 700, 'Powerful and reliable garden device that\'s when professional vertikutieren smaller to medium ground surfaces for a healthy lawn as indispensable tool. With 8 high-quality double ball-bearing knife drum weed and moss velvet knives disengages the root very effectively to tackle. Provides the powerful series motor with 1200 Watt a high torque for continuous work in progress and consistently good results. Thanks to the working depth setting in three stages, the Lawn thatcher well to the requirements of soil and vegetation. An additional parking position reliably protects the knife and at the same time the surface. The large wheels make the work in rough terrain, protecting the lawn. The device has a robust casing made of high-quality, impact-resistant plastic. Thanks to the folding guide spar can be accommodated the Lawn thatcher space-saving. The device is for lawns up to approx. 300 m² is recommended.\r\n', 'img/products img/dethat.jpg', 1, 20),
(7, 'Kids Golf Club Set', 24.99, 'Specifications:\r\nMaterial: Plastic\r\nSize: As the picture shows\r\n\r\nFeatures:\r\n- Durable,Colorful and Playful.\r\n- Great accessory for any child.\r\n- Great gift idea for kids.\r\n- Kids can play golf indoor with this tool.\r\n\r\nPackage included:\r\n1 X trolley\r\n3 X golf club\r\n3 X golf ball\r\n2 X flag\r\n2 X golf hole\r\n\r\nNote: Please allow slight 1-3mm difference due to manual measurement and a little color variation for different display setting. Thank you for your understanding!\r\n\r\nNote: There are labels on the item, spelling golf boll', 'img/products img/golf.jpg', 2, 20),
(10, 'Inflatable Water Slide', 167.2, 'Name:Inflatable Beer Pool Float \r\nMaterial:Environmental Protection PVC\r\nColor:as picture shows\r\nPackbag:1 piece,Deflated\r\nOccasion:Children toys,Stage Performances props,Halloween/Themed Party Decoration,As gifts to your kids\r\nSuitable for Indoor/ Outdoor,Such as home, Park, Garden and so on.\r\nLightweight and portable for easy play anywhere.\r\nNotice: The pictures are of the actual products. But due to the different light and monitor setting.Minor color difference maybe existed. Please understand and thank you very much.\r\n\r\n#4.8m #Surf \'N #Kids #Float #Water #Safe #Backyard #Adult #Beach #Outdoor #Holiday #Toys #Inflatable #Swimming #Coasters #Summer #PVC #Children #Play', 'img/products img/slide.jpg', 2, 20),
(11, 'Electric Remote Car(Bentley)', 230, 'Welcome to my  shop !\r\nThank you for choosing our products!\r\n★ This shop will provide you with the latest and highest quality products, all products with superior quality assurance, new original quality, original packaging, give you the best quality service! For your purchase to solve the worries! I hope that everyone can buy the best value products at the best price, we will not let you down, because we want to trade again. \r\n★  If you like our products, please give us 5 stars to encourage, thank you\r\n	\r\nPurchase Notes:\r\n★Our products are purchased overseas and the quality of our products will be strictly controlled.\r\n★ Original authentic offers the lowest price and the best quality. Limited time promotion, a limited number.\r\n★ Product images are taken in kind.\r\n★After placing an order, if you need to cancel, please cancel within 24 hours, more than 24 hours, we can not cancel after delivery!\r\n★Send from overseas countries, ship 1-2 days, deliver 7-12 days\r\nThank you for browsing our products, I hope you can enjoy shopping. I believe you will like it! Thank you all for your support!\r\nMore products to view the store! If you have any questions, please contact our customer service.', 'img/products img/bentley.jpg', 3, 20),
(12, 'Electric Ride on Pagani Kids car', 500, 'Children\'s car can ride electric car four-wheel remote control four-wheel girl boy charge four-wheel-drive swingable battery sports car\r\n', 'img/products img/pinkcar.jpg', 3, 20),
(13, 'Electric Ride On AUDI Toy Car', 299.99, '~ colour=white,red, yellow,pink,blue\r\n~ with USB,SD card connection\r\n~with music/horn/led light\r\n~ 3 steps pedal (front/ back/stop) \r\n~battery power disply LED light \r\n~Door can be open \r\n~with Seat Belt and Remote Control \r\n~battery:6v 4.5ah\r\n~Size :88*47*43 cm\r\n\r\n#sms\r\n#inbox\r\n#whatsapp0126538787\r\n#qqhouse\r\n#ElectricChildrenRideOnAudiSportCarForKids', 'img/products img/audi.jpg', 3, 20),
(14, 'Electric Ride On BMW Toy Car', 355.28, 'ATTENTION: BUYERS FROM THESE AREAS (KELANTAN, LANGKAWI, P.PANGKOR, TERRENGGANU) ,  SINCE THE SHIPMENT FEES TO THESE AREAS ARE HIGHER, IF YOU WAN TO PURCHASE PLEASE PM SELLER FOR POSTAGE FEE DETAILS.\r\n\r\nElectric car Children BMW With RC remote \r\n\r\n*Special 2.4ghz remote, wont interfere by other children electric car\'s remote\'s channel \r\n*Full function Manual gear controlled or remote controlled \r\n*Music button \r\n*USB function available \r\n*Safety belt \r\n*Charging time:8hours \r\n*Running time:1hours \r\n\r\nPackage Includes:\r\n* 1 Electric Car \r\n* 1 Rechargeable Battery \r\n* 1 Battery Charger \r\n* 1 Remote Control \r\n* 1 Manual \r\n** Model - 6v Ride on car \r\n** Suitable Ages:1-3 Years Old （35kg）\r\n** Product Safety:Seat Belt for Child, Parental Remote Control\r\n** Safety Seat and Seat Belt\r\n** Working Lights\r\n** Built in Music and Horn\r\n** Remote Control Priority\r\n** LED Lamp\r\n** Double Door Design\r\n** USB Port\r\n** Simulation Mirror\r\n** Multi-function Steering Wheel\r\n** Material:PP. PE. Plastic\r\n** Battery Powered\r\n** Battery Specification:6V\r\n** Running time:1 hour\r\n\r\nAll products will be shipped from oversea,so please kindly understand the shipping time take about 15 - 25 days. please believe that we make every effort to your delivery, our goods delivery over the mountains and rivers to your hands, please give us a five-star rating , thank you very much.	', 'img/products img/bmw.jpg', 3, 20),
(15, 'Electric Ride On Toy Truck', 660, '[1:24 SIMULATION RATIO]-- The rc race car has 1:24 scale high speed desert off-road vehicle, realistic desert off-road vehicle design has cockpit, shock absorber, high speed motor, non-skid tires and a strong body, bright LED lights, providing ultra-realistic driving experience\r\n[HIGN SENSITIVE]-- The mini rc cars for kids’s remote control distance of 15 to 20 meters, high sensitivity wireless remote control and transmitter with strong anti-interference ability\r\n[EASY TO OPERATE]-- The rc jeep for girls toddler just only use the remote control to operate, the remote control has forward, backward, left, right four-way direction control method, you can control it how to play\r\n[HIGH QUALITY MATERIAL]-- The remote control car’s body is made of high-quality ABS plastic, which is safe and healthier. Used healthy paint spray materials on the surface, it\'s moisture-proof and will never fade\r\n[EXCELLENT DESIGN]-- The off road rc crawlers with four powerful non-skid tires, this all-terrain radio-controlled vehicle can operate on flat ground, bumpy roads, hillsides, beaches, wetlands, grass, indoors or outdoors', 'img/products img/truck.jpg', 3, 20),
(17, 'Inflatable Rolling Wheel', 84.57, ' Name:Inflatable  Water Wheel  Material:Environmental Protection PVCColor:as the picture showsPackbag:1 piece,DeflatedOccasion:Children toys,Stage Performances props,Halloween/Themed Party Decoration,As gifts to your kidsSuitable for Indoor/ Outdoor,Such as home, Park, Garden and so on.Lightweight and portable for easy play anywhere.Notice: The pictures are of the actual products. But due to the different light and monitor setting.Minor color difference maybe existed. Please understand and thank you very much. ', 'img/products img/roller.jpg', 2, 20),
(18, 'Kids Sport Mini Football Set', 15.99, 'Easy to install, promotes your kids manipulative ability Lightweight and portable, you can use it indoors or outdoors Durable material and bright color, make it attractive in price and qualityPerfect for young kids for Fun ;Great for indoor and outdoor use.Recommended for Kids Ages 3 Years and Upwards.Great for Team Play or Practice scoring goals with friends;The goals require no screwing together, each piece just pops into the next.', 'img/products img/soccer.jpg', 2, 40);

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `user_id` int(11) NOT NULL,
  `fullname` text COLLATE utf8_bin NOT NULL,
  `username` varchar(500) COLLATE utf8_bin NOT NULL,
  `gender` enum('male','female') COLLATE utf8_bin NOT NULL,
  `birth` varchar(500) COLLATE utf8_bin NOT NULL,
  `addresss` varchar(500) COLLATE utf8_bin NOT NULL,
  `email` varchar(50) COLLATE utf8_bin NOT NULL,
  `phone` varchar(500) COLLATE utf8_bin NOT NULL,
  `passwordd` varchar(255) COLLATE utf8_bin NOT NULL,
  `imagee` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`user_id`, `fullname`, `username`, `gender`, `birth`, `addresss`, `email`, `phone`, `passwordd`, `imagee`) VALUES
(41, 'faris', 'jack', 'male', '1123-03-12', 'Jalan Cyber Heights, Cyber Heights Villa, Queenview 3-6, lot 6, Cyberjaya, Selangor, 66659', 'minching1999@gmail.com', '0166609005', 'abc123', ''),
(44, 'Faris Ahmad Khan', 'jakku', 'male', '1998-12-12', 'Jalan Cyber Heights, Cyber Heights Villa, Queenview 3-6, lot 6, Cyberjaya, Selangor, 66659', 'faiezan07@gmail.com', '016667878', 'abc123', ''),
(53, 'Goh Min Ching', 'healer', 'male', '1999-11-06', 'Jalan Cyber Heights, Cyber Heights Villa, Queenview 3-6, lot 6, Cyberjaya, Selangor, 66659', 'minching1999@gmail.com', '0166609005', 'abc123', ''),
(56, '', 'tim', 'male', '1998-03-01', 'something random 99th street, sabah, Malaysia', 'asd@gmail.com', '0166609005', 'abc123', '');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `order_id` int(11) NOT NULL,
  `username` varchar(200) COLLATE utf8_bin NOT NULL,
  `total_price` double NOT NULL,
  `item` varchar(500) COLLATE utf8_bin NOT NULL,
  `payment` varchar(500) COLLATE utf8_bin NOT NULL,
  `purchasedate` date NOT NULL,
  `status` varchar(200) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`order_id`, `username`, `total_price`, `item`, `payment`, `purchasedate`, `status`) VALUES
(48, 'healer', 185.3, '7p_2q;  17p_2q;  ', '', '2019-10-05', 'Delivered'),
(49, 'healer', 256.85, '17p_1q;  7p_1q;  2p_1q;  ', '', '2019-10-05', 'Not Delivered'),
(50, 'healer', 119.56, '17p_1q;  7p_1q;  ', '', '2019-10-05', 'Awaiting'),
(55, 'fred', 119.56, '7p_1q;  17p_1q;  ', '', '2019-10-05', 'Awaiting'),
(56, 'asdasd', 193.57, '17p_1q;  1p_1q;  ', '', '2019-10-05', 'Awaiting'),
(57, 'goh min ching', 10, '', '', '2019-10-05', 'Awaiting'),
(58, 'goh min ching', 94.57, '17p_1q;  ', '', '2019-10-05', 'Awaiting'),
(59, 'healer', 34.99, '7p_1q;  ', '', '2019-10-05', 'Delivered'),
(60, 'jack', 119.56, '17p_1q;  7p_1q;  ', '', '2019-10-06', 'Awaiting'),
(62, 'tommy', 238.77, '16p_4q;  11p_1q;  ', '', '2019-10-06', 'Delivered'),
(63, 'tommy', 133.99, '1p_1q;  7p_1q;  ', '', '2019-10-06', 'Not Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `resetpassword`
--

CREATE TABLE `resetpassword` (
  `pass_id` int(11) NOT NULL,
  `code` varchar(255) COLLATE utf8_bin NOT NULL,
  `email` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `resetpassword`
--

INSERT INTO `resetpassword` (`pass_id`, `code`, `email`) VALUES
(44, '15d87c58806016', 'jakkuwellington@gmail.com'),
(45, '15d87c59823f64', 'minching1999@gmail.com'),
(46, '15d8831edd514f', 'jakkuwellington@gmail.com'),
(47, '15d8832313a9bf', 'minching1999@gmail.com'),
(48, '15d883313831ec', 'minching1999@gmail.com'),
(49, '15d88334e52c02', 'minching1999@gmail.com'),
(50, '15d883387e4573', 'minching1999@gmail.com'),
(52, '15d883415a8301', 'jakkuwellington@gmail.com'),
(54, '15d883528a3b3b', 'suraya.nurain@gmail.com'),
(56, '15d883ffbb9791', 'jamesjohnjoe@gmail.com'),
(57, '15d884c2a05978', 'jamesjohnjoe@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `item_rating`
--
ALTER TABLE `item_rating`
  ADD PRIMARY KEY (`ratingId`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `resetpassword`
--
ALTER TABLE `resetpassword`
  ADD PRIMARY KEY (`pass_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `item_rating`
--
ALTER TABLE `item_rating`
  MODIFY `ratingId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `resetpassword`
--
ALTER TABLE `resetpassword`
  MODIFY `pass_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
