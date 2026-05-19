-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 19, 2026 at 09:13 AM
-- Server version: 8.0.45-0ubuntu0.24.04.1
-- PHP Version: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bizmails_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `domains`
--

CREATE TABLE `domains` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `domain` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `mailboxes` int NOT NULL,
  `created_mailbox` int NOT NULL,
  `maxquota` int NOT NULL,
  `dkim_key` text COLLATE utf8mb4_general_ci NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domains`
--

INSERT INTO `domains` (`id`, `user_id`, `domain`, `description`, `mailboxes`, `created_mailbox`, `maxquota`, `dkim_key`, `date_created`, `date_updated`) VALUES
(1, 2, 'jobsinindore.net', '', 100, 2, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAudhFk1vMBcE5ARmdjmppwqFTQ6NGOa3FVwif7jLN3yp6v12KT/aeHi7Jf4GT3Y9V9vYjHxnccVf374SqbmwbmxfgVnC+0mLBnAktOmblPXsTl/Q0f9Z6lKXGOVlA4Au24Q3sHcldsDxte9F8HFkwf3EI+e98WZNhEioaoNNShAblKDoupUKbReg13qRRRA2rkFUJawzn44mVlAUJnQ43V5P2UBlY1oue0yieOK4IAQg0jP3ddkg1unXdB1NuhxMBHlPGo+dTI5achDzcLohUvqfwKc79Ur6Jh0Bng0nWRppIjrs7Va3+OzNyi0xkQuXynmUrZ2Bxl29aXtKPek+1MwIDAQAB', '2025-05-01 11:48:03', '0000-00-00 00:00:00'),
(4, 22, 'jkcassoc.com', '', 50, 4, 1024, '', '2025-05-21 00:03:33', '2025-06-30 02:45:53'),
(6, 7, 'digitech-guide.com', '', 1, 1, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA4ccXCgeNMY2JyozjEtNkWtdCfsrnKvHFRTasBM5NdQO/Qfp5Qx04tm/GMPWfPs+6g8/h0J0HAfT0GLsEsjyCn7vmqr0sFb4YYBKRqZJMDpqw2uM+9vFKhQRrQ4DsSaSrDHMhbc+PP1I8dIN+TbyjSY7b8y8WowqRAE04kOYbKF40nLpPej1nxHESzKghvfPbKr7vhSrrqVV9fN2qaY4EzKTbxZCPXGQAtbSms5Da5dJQTzx8ANQOgHpE228t9NUeNU0pnpasTv1XPAfexUCIaVUrHd9kOe0lXS7MbXQvSsshNpBzHbS09ULelD00OrC/zIGU8mJR5GngUWWyCN0YRwIDAQAB', '2025-05-21 11:24:04', '0000-00-00 00:00:00'),
(7, 26, 'pridefulspirit.com', '', 100, 0, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA2/9eqKD4j/e2KK+b0pNW6QmBLVgKRyeZnvQrbVIbVa6l22lUInp1jBFf26ZxLbUTJijsvO97HHNi0WHxRwMqyg4xm1FOKYKGH9x0Q+lTe81/QjnlxEgPcGbckl0MWNDGmuORDaM59H+OQcYQxLyoPYccOrvN1M4eqMmZ/7cvoX0b/jalYe6hU4RhAV2rHpTVs+TbEBI4TXrFd8Jc3PpL7DifuGGls+KWDE7J6DiqFK2l6ZPW1aXxLlSWL3cFG2wfqZ5wVjiiFQ4ZnVstwAuYX1tSs04Zwwcy3p4z2L+7NRmVB9fICYovg+NVAH0R+PsUkQl6tZhDmCUd9WqcvpR+BQIDAQAB', '2025-05-23 00:04:37', '0000-00-00 00:00:00'),
(8, 22, 'mta.rocksolid-fit.com', '', 50, 1, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA3diJoalnSLj/3m+2fpRf4rU/uM3GqE+S2fJ+NmIUF8AuX63YxcC4YocvYV05qq9+9CortizVnmeWALL/TB61tV8QVmLifiKUHOpWwlpEvslJi1hSya1CcAL6UW65+/VL2rVrmxG12yW7KaeZNZKix7Q9otvPV+72i6YksI706CVDi0ARMtbgZ731U3CnfQqf1C7J7236ZqQprpunCMMftbrqGE4lmOYPT3GloOyUzKOmsjnepoOAdub6G0wjpna5svFQWEA1zmoHfSLyZuQhJHKJaSChBq6Y2u7DYFjnPOfgFKkX9jibUcDmCQI9TuPdTSz7OvVAAqQ3ABa4iy7h8wIDAQAB', '2025-06-05 20:19:01', '0000-00-00 00:00:00'),
(9, 22, 'rocksolid-fit.com', '', 50, 4, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAtDZskYmrC5Hluu74ilfdxLOtTrTXFfp44+JguaSDG3SiJPe39F/Zmyw/O93fSAvyoDJ1VNj45xhNVFQt44+B+jAl35T6bbMOgThuS07q6clHYkG9FyxLtsba3FXp46L8uOCTShWYSUylqi+OvA0RB22SBR7JeC2U0tJPUr9voP4wRVgQmrjFnjYEAb4KJr0n+rnZdnyfu+K4QJ7RTLXMrbr2QpNm6faOkl6X2OVkLbqRFq1m+T8hsy485wywqUbj/jwQ9EJPuAfRdGgan/BjJVEyjH/AVEExjdpQe06OySJSnggr6cIRCpaclThWnSnH55952hJpGPzWy7KA6L07IQIDAQAB', '2025-06-11 20:44:48', '0000-00-00 00:00:00'),
(10, 23, 'new.com', '', 1, 1, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAsXvzSORloBSQP1wyhW+9fA8oCrdW8YppJWrb3MTiejU4dCy6xBPGdwYxEr6c1loRb8kJO6+bdytQw06qCyRqEqmukDIKqnzQUNAVgE4X9sX10z45slhKlLQS9PlA2qpEHcnLI5TKASzYFjujII52wM43vW8yoXY7JtmPtqBAY0Y7qjqYJIsjZyHnoMfaHAFFPxYlG9PrVSIMk4gQkd9oN7OC/Z3uGnuBgx44oSXEhUNVxrQBXWO7a4x6WnO+v8jpVJOePhqbn3zOKYp+RrgfkhWRlxHcPG/YbYEIVXv9pjkrPi0kAZQDk8QTbISDZs2e+y5k4CrVPbSsfalZZDjUBwIDAQAB', '2025-06-16 04:54:57', '0000-00-00 00:00:00'),
(11, 31, 'b2media.net', '', 1, 1, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwSlB9pV7vEQcB4AXGbXeunoPZcgfYCvU7MmjPJBSySkuzInb7873VEeuQjHXAwIAx9n4n7rXyVG3nCwQda9kcdxECt3o4ZjFfg7tCmzxojWGQEmn5YR43KJ68SspyJESOP18yyF+VQuvQjqMA4JiW8ooW8wiK5XG/EDGjMWK1/Nhk8S6Y411PFfchsIU9MQd/HNa3K91RsiYXW9rLKQBGnu9anwPwpMWyHveuo//ybaSM/wwzmYQUDl2PfDTfqHSZyaaSrwJ4L/qjXFpwZotCHao9Ai+a8Vr69CYfTSBjry1baPtK2gmUtYy/b4Lh/9soZQWjF8vsaWk/r58Zd1VdwIDAQAB', '2025-06-21 08:45:14', '0000-00-00 00:00:00'),
(12, 32, 'smartsona.no', '', 100, 3, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAiQJdn2bNFrdZtV7RrZNRyHUFNXg+Hxgru7FmP1Rgtx1mpo11VcMEnHY/RN9L8E30+biQfW6JvJUhGaXiq+0huayDwGTuJ6kSl097Z8a+HPA0rKnRoS1v2fvNVCXj0GL+BxKNELPxUscZYY+AeuGJiDghKme5PlqQuxAfH/D5Et3577HxVTHawN62K6HrMv+ue/+aqU9g1LWavCn7OsyYuOU0+CFQtadOtSAqNcI70nq5yO7bi94AI2/RQ9iHVMS+VKjeO8bRjNGB659iTK7mDAFt1Z4QKThVIfaDBuI3dc5a0w6La1ArwWs2D9MY6HY9OeIJ8C8PDqiMACyU9UhXmQIDAQAB', '2025-09-22 13:44:52', '2025-09-23 09:14:43'),
(13, 32, 'aifuturetalk.com', '', 100, 0, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAtvpYCpy3Mnf9q2vNTIoAFrZ1Qud3DDb861mVaO2KMv0eykWoZbC9LXZvf2wT2SqsysLlvOSBfNyYVTFNO8ks/WVVA8EvSsHs6ozTn1VnhRRK2Fg89RMO/UAgJQC2McA3rDEoH6AHmAYkM0mV6mqNQpIxL5xNV2FB7eu3rbnhk4renyly40PWU2+jfHz5YohqF0xrQyd/+XLOg+uP0TpVVZUoT9cPeOVf7UnJh8/OFUV1zZgQsw7XaiDS4lF/10sdLW8jTIOC2ItAm0tLp/sVh32AvfLkXSYI9KeZBFyhSJnn9QGPnmSOVQr9doiHN4FYdkg/RUKZyiPYmBoO3XRCewIDAQAB', '2025-09-22 18:46:14', '0000-00-00 00:00:00'),
(14, 32, 'smartsona.com', '', 100, 0, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA3eH9D8zQO7YXOkFufxE0EKiztVjxpAv/NJzfnDCAzqtIhIzAkEAmRgTd+6ElZu1mK96TNnbpPdLGkM+XYWk8uAeyAbjdivT3SaK6vzhhIiHoaHjbZC6o3VUjCrvYpEqEyREQzPS2wQ9se7wWbBDw7OhMZ54/nhCEYZkVEyN4OUq2q9l2v6+Gl9V1R/7t7sFXIpg1zdBsuOKUZWfafru4z/F5r8dj+pACIcKVkfavmUCAcLOzEEY2K/qpecHDMPfs1yopDue23F5Vnc9INR3bfipWLlPhdtRYlyW/g/4Qv1ubOx0eao928qTbE6R80vDWcO+AJUywRB/XtGA1C1qbRwIDAQAB', '2025-09-22 18:52:18', '0000-00-00 00:00:00'),
(21, 33, 'nexora-project.com', '', 1, 1, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAt6EPBlWHvGwyrsYV7KUOnxsy7USIqp0BKnfdp7XLX5kxu+vvn273bymcmGrXDXwzZshdYcR+O2R9tN4J/BmFJlu5IAycUdECQRnVSh4vANDwmDOd4lPtoxaR74W3egXhsFnMYxVmaHEzPoeFaq/ywEG1s+YzvoR0WkyEe3fCmV8YSK1TViTgjbdtWBsTclVAKOeXsaAYIgkJMkdAwi3Il3ULnfhu+S926qjAb7a5u/4AcWH9xD2AKo9ebz0hj5yCfo0E1Zh3QPaehZRq8fj+98lQ5bOZ5XNRIpSThlv7LRaWqXI7FUGDimNggiACX25/1G+yk1TS2R++va8BnPWzCwIDAQAB', '2025-09-26 01:48:31', '0000-00-00 00:00:00'),
(22, 36, 'mikewinston.net', '', 5, 3, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAsmnym/uooqNnOedLMGpRp/HME4+E5OHvSdStQkJXUBKZiZp1agSWp4lzHdlmPuIcjdeS+R8OBRLmo0Z0wfhHFlG5yZPeIe8/keYGqRawMMVILTD7FjRcelNYaoi7ZqJ0CtbqFDN8hJS5KQpKGwMtj58snyWR+EkA1iAaGACxvKyd/06rbZyOYOeVqxywJNkNKLeGAhl/BwLaCd1OsaVAsawaHEYuVxwvea/nmcENOZQq4cFQ/vXihxcu+9mSbno7qtBiYA486glN+QE8TqidOJOXkXSiDDPHsU7Azi8fFYBNjq9i+Qms4fmiUYjuKCKD6tlKn1LP0iVd0+sNpOflHwIDAQAB', '2025-11-16 03:29:27', '0000-00-00 00:00:00'),
(23, 40, 'tatatech.us', '', 100, 3, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAuszoZoXPdZzQwRb9tQUDkB4eAh32umfFUnw+bIxcJgHWz0131Y1SKNzqQVDEKp+EKt5j1YaziWu6BH7TWprjFrEWWP9w9vmgsBs2VlocBHjEYjZ1EyvzK2idQDWqWJhER2zeBiCC285gjYrGpPaEQd7tpeoG3xy/pcP8AsXk8/cBLNV23dHCBpuj658msRMGuATL2/Ofg2rdkj0r6kqGeL/6/2El2ULOblZdBtR/y5pXhSCEQG1IeBki8GePGTWt1OdwNy8iVODw4H4IYT9TAhwchASdNfG0hbF2S3pNRhPSEDO/1RyKOvXCKGX87xZ+K0roQwjtNFzAC3KDQeOXqQIDAQAB', '2025-12-17 03:26:47', '0000-00-00 00:00:00'),
(24, 40, 'harvestcircleinc.com', '', 100, 6, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAm1fK6NvEoKA/mVtOVwkiD4bxfIdmPyl0RMhUNZ7YGn+mjlw1tb3Da18sW7H1EY8EDg56NgtxtwiYiQI9Ap/UCRSkYu3AEhToWXwwmLGC1hRiojjbPtOdTF5Lv8TIs3Js8o9OAIAb7Dmzr2M6EnrUqSJrsclM1wBGWE3mujb6R23Sptrhtf4HDMhz2KAJKLtg8KssxA7a467FmMTM8FoK0xP6lxUphd3g9+v2/v6wrzI839GsMZU6pb5a2uMN7wAMnx9/tWk9StkL/ap2pF0l80+72vwxYkrWSBRaMuYZYrV5MI0W1/6oX9ez756Z55dZ6t+bjYL6cZYZjE+uHnPzTQIDAQAB', '2026-01-16 15:26:42', '0000-00-00 00:00:00'),
(25, 27, 'bestfordigital.com', '', 50, 0, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAra6huMncfqDvz19yVH9innu4aCt+ezjeza7x9NF0sz1tfuJ1zoGam9b2XsOeQqA5JQn0ouX7dyWF2aNEPmFB6Ny/p00SXe0alpiMdMhgenHASo2bi7aLFhD8bmQ3BNvXWvdUde1mk/dqOHZgnkdg2lrJ8q5GcfX3dTBIPjYuDs118PkxcwXl9m0YvvvN/K8tg7IjDLlXh7RwAYb/AAGWeMfHFEBaRnwAo0mpAm8BC2Oq5PU86S9/QGoubhFtkyt33RJRW0VpucT84JNsXhg7lsZbYbz2flsGf+9UfOL6wdQaTn8Tkb5HZu5nMjQt+B6gt3Upjv3VKyfdMEZ129f8HQIDAQAB', '2026-02-05 16:15:32', '0000-00-00 00:00:00'),
(26, 41, 'remedytaxservices.com', '', 50, 6, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAuTv74pL+Gxg/jJaPKnBY9GXbTBDRpAv9Z3t0oSqdtno6oBXjsYw7Y8hMi0AjG2klE58WwY0cMWUyJFjH8Z2I9q07W1oTahJvT+DVVS+ZBnxvNSSJTZmedNdhmSNsX2s8SJAs5R8VlFrYIynCSAwkQ/46C6kg0mnUgByd0wpKD1Gkv0j9GGYo7RQDSrwq3dMMiIUPkxraGchdyO6ay3Vcn4j7YHKR1Qzwu3EtozAVIzveGwZ3kmi6K4Q2lK0w9caljUTzI4t4Am8aIFCtJGXsrvkb7gwcP2KsCVk1Q2rIXCGVA+Z7K7kmn+jwcdl8J6BMazacDBZdEjJemdBEGn5SbwIDAQAB', '2026-02-27 13:44:26', '2026-02-27 14:35:13'),
(27, 3, 'fish.com', '', 1, 0, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA3ZC0jbbeE+l1kd0dIbnQDQz5Ht6bFJ6sC7KtHa93WDGovyL6lO9MaOX+GwYez8QYKyDnyoCJXlECGBV7eVRZPeYs49sebnYX1v4MRKqVIDgssgXb9pksFYMY6lLCAbgO55yJjfcmKIIbfQdLb62d7QuOaqqXSHREna2rhFh6qqF7JwiN7fHAlRXcBEhlA8s5qKHgC+J6XZ2TPYrDAlAsKgqwor0f3YrmjiP0TLiNR4+G1AXwuJN0EaiM8u0gV8NGMAdXGxHHyVHZ2v+nMyNyzz91bjIycqiFiB14QYsm0g7hq2gtDt7ADRWQzJBHDnDrRJAXrJo+VmuQv0+WEMDs4QIDAQAB', '2026-03-16 07:29:10', '0000-00-00 00:00:00'),
(28, 40, 'altorooftopnyc.com', '', 100, 8, 1024, 'v=DKIM1;k=rsa;t=s;s=email;p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA6BwGEiLH1pwGcviJXzdH2XqVya/ikN877L3ZK1PHbTZiDVpKqsjoawd8+wfhAutXmHJ3aqcf1vAeFbccQtVEFs8Zhl6HWHw0uYRja7lIBYQ0BFDcbYjveZf3lz3L+ALQpg+o5w8NY4d1vvc2uBOm2P8rMj/VmIEPopbpxaaYx8VH4VjdfZRfjdzAVTkrV0tqAFmn8Bcaajhoa7pBWEG2ZXZ6wgoKDzo9+Lbb1MjE6reklcdkKKrKca32joGuNFi9FstjoefmweR3oQQjl2LKY9iVnV+tWQA0ngcXV/CQoosN7hG5z25c3HcYNpqAnuPzFLfkM9ck+aG978mg1tPWlQIDAQAB', '2026-04-06 18:03:03', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `domain_selling`
--

CREATE TABLE `domain_selling` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `page_title` varchar(255) NOT NULL,
  `affiliate_link` varchar(255) NOT NULL,
  `page_logo` varchar(255) NOT NULL,
  `page_favicon` varchar(255) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `date_updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emails`
--

CREATE TABLE `emails` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `domain_id` int NOT NULL,
  `email` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `maxquota` int NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emails`
--

INSERT INTO `emails` (`id`, `user_id`, `domain_id`, `email`, `name`, `status`, `maxquota`, `date_created`, `date_updated`) VALUES
(1, 2, 1, 'mytestabc@jobsinindore.net', 'mytestabc', 1, 1024, '2025-05-01 11:48:46', '2025-05-02 10:21:33'),
(2, 2, 1, 'mymail@jobsinindore.net', 'mymail', 1, 1024, '2025-05-02 11:02:11', '2026-03-17 06:14:06'),
(3, 22, 4, 'ask@jkcassoc.com', 'ask', 1, 1024, '2025-05-21 00:17:24', '0000-00-00 00:00:00'),
(4, 7, 6, 'admin@digitech-guide.com', 'admin', 1, 1024, '2025-05-21 11:24:38', '0000-00-00 00:00:00'),
(5, 22, 4, 'info@jkcassoc.com', 'info', 1, 1024, '2025-05-26 22:33:13', '0000-00-00 00:00:00'),
(7, 22, 8, 'noreply@mta.rocksolid-fit.com', 'noreply', 1, 1024, '2025-06-11 20:28:25', '0000-00-00 00:00:00'),
(8, 22, 9, 'valued@rocksolid-fit.com', 'valued', 1, 1024, '2025-06-11 20:58:26', '0000-00-00 00:00:00'),
(9, 22, 4, 'jkcollins@jkcassoc.com', 'jkcollins', 1, 1024, '2025-06-12 02:22:21', '0000-00-00 00:00:00'),
(10, 23, 10, 'abc@new.com', 'abc', 1, 1024, '2025-06-16 04:55:21', '0000-00-00 00:00:00'),
(11, 22, 4, 'testxyz@jkcassoc.com', 'testxyz', 1, 1024, '2025-06-16 04:56:18', '0000-00-00 00:00:00'),
(12, 22, 9, 'unbreakable@rocksolid-fit.com', 'unbreakable', 1, 1024, '2025-06-17 19:57:58', '0000-00-00 00:00:00'),
(13, 22, 9, 'social@rocksolid-fit.com', 'social', 1, 1024, '2025-06-17 20:36:11', '0000-00-00 00:00:00'),
(14, 22, 9, 'ask@rocksolid-fit.com', 'ask', 1, 1024, '2025-06-17 20:36:34', '0000-00-00 00:00:00'),
(15, 31, 11, 'support@b2media.net', 'support', 1, 1024, '2025-06-21 08:47:00', '2025-06-23 09:41:48'),
(16, 32, 12, 'post@smartsona.no', 'post', 1, 1024, '2025-09-22 16:31:03', '2025-10-13 08:29:15'),
(17, 32, 12, 'Daniel@smartsona.no', 'Daniel', 1, 1024, '2025-09-22 16:34:13', '0000-00-00 00:00:00'),
(18, 32, 12, 'Steinar@smartsona.no', 'Steinar', 1, 1024, '2025-09-22 16:34:46', '2025-10-19 08:01:40'),
(19, 33, 21, 'support@nexora-project.com', 'support', 1, 1024, '2025-09-26 02:22:03', '2025-10-06 00:04:44'),
(22, 36, 22, 'michael@mikewinston.net', 'michael', 1, 1024, '2025-11-21 04:59:30', '0000-00-00 00:00:00'),
(23, 36, 22, 'mybizbox@mikewinston.net', 'mybizbox', 1, 1024, '2025-12-09 06:30:51', '0000-00-00 00:00:00'),
(24, 36, 22, 'mdbusiness@mikewinston.net', 'mdbusiness', 1, 1024, '2026-01-01 22:45:27', '0000-00-00 00:00:00'),
(25, 40, 24, 'Tewodros@harvestcircleinc.com', 'Tewodros', 1, 1024, '2026-01-16 15:38:10', '0000-00-00 00:00:00'),
(26, 40, 24, 'mismack@harvestcircleinc.com', 'mismack', 1, 1024, '2026-01-16 15:38:58', '0000-00-00 00:00:00'),
(27, 40, 24, 'Miki@harvestcircleinc.com', 'Miki', 1, 1024, '2026-01-16 15:39:42', '0000-00-00 00:00:00'),
(28, 40, 24, 'info@harvestcircleinc.com', 'info', 1, 1024, '2026-01-16 15:40:36', '0000-00-00 00:00:00'),
(29, 40, 24, 'Hanaalem@harvestcircleinc.com', 'Hanaalem', 1, 1024, '2026-01-16 15:41:08', '2026-01-29 01:23:42'),
(30, 40, 24, 'admin@harvestcircleinc.com', 'admin', 1, 1024, '2026-01-16 15:41:52', '0000-00-00 00:00:00'),
(31, 40, 23, 'support@tatatech.us', 'support', 1, 1024, '2026-01-16 15:55:31', '0000-00-00 00:00:00'),
(32, 40, 23, 'info@tatatech.us', 'info', 1, 1024, '2026-01-16 15:56:05', '0000-00-00 00:00:00'),
(33, 40, 23, 'tata@tatatech.us', 'tata', 1, 1024, '2026-01-16 15:56:26', '0000-00-00 00:00:00'),
(34, 41, 26, 'info@remedytaxservices.com', 'info', 1, 1024, '2026-02-27 14:29:15', '0000-00-00 00:00:00'),
(35, 41, 26, 'mahfuz@remedytaxservices.com', 'mahfuz', 1, 1024, '2026-02-27 14:37:10', '0000-00-00 00:00:00'),
(36, 41, 26, 'henok@remedytaxservices.com', 'henok', 1, 1024, '2026-02-27 14:37:49', '0000-00-00 00:00:00'),
(37, 41, 26, 'derje@remedytaxservices.com', 'derje', 1, 1024, '2026-02-27 14:38:39', '0000-00-00 00:00:00'),
(38, 41, 26, 'daniel@remedytaxservices.com', 'daniel', 1, 1024, '2026-02-27 14:39:22', '0000-00-00 00:00:00'),
(39, 41, 26, 'dereje@remedytaxservices.com', 'dereje', 1, 1024, '2026-03-11 23:30:37', '0000-00-00 00:00:00'),
(40, 40, 28, 'info@altorooftopnyc.com', 'info', 1, 1024, '2026-04-07 02:31:55', '0000-00-00 00:00:00'),
(41, 40, 28, 'Grant@altorooftopnyc.com', 'Grant', 1, 1024, '2026-04-07 02:42:38', '0000-00-00 00:00:00'),
(42, 40, 28, 'Mickey@altorooftopnyc.com', 'Mickey', 1, 1024, '2026-04-07 02:43:10', '0000-00-00 00:00:00'),
(43, 40, 28, 'Chris@altorooftopnyc.com', 'Chris', 1, 1024, '2026-04-07 02:43:43', '0000-00-00 00:00:00'),
(44, 40, 28, 'Sonny@altorooftopnyc.com', 'Sonny', 1, 1024, '2026-04-07 02:44:12', '0000-00-00 00:00:00'),
(45, 40, 28, 'Anthony@altorooftopnyc.com', 'Anthony', 1, 1024, '2026-04-07 02:44:43', '0000-00-00 00:00:00'),
(46, 40, 28, 'Events@altorooftopnyc.com', 'Events', 1, 1024, '2026-04-07 02:45:12', '0000-00-00 00:00:00'),
(47, 40, 28, 'Rsvp@altorooftopnyc.com', 'Rsvp', 1, 1024, '2026-04-07 02:45:39', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `u_id` int NOT NULL,
  `u_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_pic` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_firsttime` tinyint NOT NULL,
  `u_type` tinyint NOT NULL COMMENT '1-Admin,2-Users,3-Team Member, 4-Client, 5-Reseller',
  `u_status` tinyint NOT NULL COMMENT '1-Active,2-InActive,3-Suspicious, 4-none-Suspicious',
  `is_fe` int NOT NULL,
  `is_fe_golden` int NOT NULL,
  `is_oto1` int NOT NULL,
  `is_oto1_gold` int NOT NULL,
  `is_oto2` int NOT NULL,
  `is_oto2_gold` int NOT NULL,
  `is_oto3` int NOT NULL,
  `is_oto3_gold` int NOT NULL,
  `is_oto4` int NOT NULL,
  `is_oto5` int NOT NULL,
  `is_oto5_gold` int NOT NULL,
  `is_oto6` int NOT NULL,
  `is_oto7` int NOT NULL,
  `is_oto8` int NOT NULL,
  `is_oto9` int NOT NULL,
  `is_oto10` int NOT NULL,
  `is_oto11` int NOT NULL,
  `u_parentid` int NOT NULL DEFAULT '0' COMMENT 'default = 0',
  `u_purchaseddate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `u_planupdate_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`u_id`, `u_name`, `u_email`, `u_password`, `u_pic`, `u_firsttime`, `u_type`, `u_status`, `is_fe`, `is_fe_golden`, `is_oto1`, `is_oto1_gold`, `is_oto2`, `is_oto2_gold`, `is_oto3`, `is_oto3_gold`, `is_oto4`, `is_oto5`, `is_oto5_gold`, `is_oto6`, `is_oto7`, `is_oto8`, `is_oto9`, `is_oto10`, `is_oto11`, `u_parentid`, `u_purchaseddate`, `u_planupdate_date`) VALUES
(1, 'Ana', 'admin@smartinbox.com', 'bc03ea5f3bdfa8b8805c6d240717deb6', '', 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-01 09:46:28', '2025-05-01 09:46:28'),
(2, 'Saifiyan', 'saifiyan.shaikh@pixelnx.com', '25f9e794323b453885f5181f1b624d0b', 'uploads/users/user_2/profile/1742217387_078f306b7aec629ed94a.jpg', 0, 2, 1, 1, 0, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, '2026-03-17 06:13:05', '2026-03-17 06:13:05'),
(3, 'omprakash', 'omprakash.jha@pixelnx.com', '202cb962ac59075b964b07152d234b70', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-03-16 07:28:37', '2026-03-16 07:28:37'),
(4, 'Reviewaccess', 'reviewaccess@smartinbox.co.in', '0c9d5a71957b742187f21616ee196459', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-01 12:40:52', '2025-05-01 12:40:52'),
(5, 'Steve Tari', 'contact@successwithsteve.info', 'cbea5dc599884b6b5817bf6676216108', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-17 11:33:37', '2025-05-17 11:33:37'),
(6, 'Cyril Gupta', 'cyrilgupta@gmail.com', '8439881ec3122645123e6d73198bfc9a', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-16 04:41:07', '2025-05-16 04:41:07'),
(7, 'DigiTech', 'topvicweb@gmail.com', 'c2ecc4f0647442d42406023b89a5afd5', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-17 11:34:59', '2025-05-17 11:34:59'),
(8, 'mikemaine', 'mike@mikefrommaine.com', 'e19d5cd5af0378da05f63f891c7467af', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-18 22:01:39', '2025-05-18 22:01:39'),
(9, 'test user', 'ipncheck15@mailinator.com', 'ff536979dfc6f1ffbe5bd952c7f48497', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 10:09:53', '2025-05-19 10:09:53'),
(10, 'nitesh', 'nitesh.modi@pixelnx.com', 'a24a48ea68f4ecfe006b9ddd68e59db8', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 10:29:24', '2025-05-19 16:44:46'),
(11, 'test user', 'ipncheck16@mailinator.com', '41d4fe94a13571c2a602709a7d4efdc0', '', 0, 2, 1, 1, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 10:30:58', '2025-05-19 11:30:45'),
(12, 'Brett Ingram', 'team@levrige.com', 'd74e7718cde63943f881165d952544db', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 12:55:39', '2025-05-19 12:55:39'),
(13, 'Rudiger Adermann', 'bobadermann@ymail.com', '63514b95f5796388fdfa4bc19e03ad70', '', 0, 2, 1, 1, 0, 1, 0, 1, 0, 1, 0, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, '2025-05-19 17:05:16', '2025-05-20 09:53:31'),
(14, 'Jack Smith', 'swissjack95@gmail.com', 'd07086caf3b9d13fe3aaaa0122f0c61e', '', 0, 2, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 18:35:04', '2025-05-19 18:38:04'),
(15, 'earl adkins', 'alohaearl@me.com', '5d0248005885f8e8eab9e86e3f797b89', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 19:09:05', '2025-05-19 19:09:05'),
(16, 'Mr Koolvibes Hines', 'koolvibesphotostudio@gmail.com', '0f065ea3211f9b40f8a3243f5c5fd9de', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-19 23:16:03', '2025-05-19 23:16:03'),
(17, 'Richard Thompson', 'mybusiness11449@gmail.com', 'db6fa9fc44e1d7d28ae26744c73a1b3c', '', 0, 2, 1, 1, 0, 0, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 04:41:06', '2025-05-23 18:45:06'),
(18, 'Potato Richardson', 'equinetours@jps.net', '023b0738edd0d0bcf058fdf59c663097', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 05:11:58', '2025-05-20 05:11:58'),
(19, 'Ashok Patel', 'catalogmaker01@gmail.com', 'ab5827a14833c5b7f8e079ace1257bd6', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 06:12:06', '2025-11-16 15:21:36'),
(20, 'Timothy Egeland', 'thedidyouknowagency@gmail.com', '51aed1d48178c5d273624771d721e4eb', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 11:09:07', '2025-05-20 11:09:07'),
(21, 'Donnelle Chandler', 'donnelleechandler@gmail.com', '570e4c104b35f999ea995ebf67111da6', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 18:11:06', '2025-05-20 18:11:06'),
(22, ' John Collins', 'partners@jkcandassociates.com', '392594bf436ea28f365d665bbe10ebcb', 'uploads/users/user_22/profile/1747785166_9ed0bc4e7f224c610525.png', 0, 2, 1, 1, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-20 23:29:06', '2025-05-20 23:35:07'),
(23, 'new', 'new@new.com', '202cb962ac59075b964b07152d234b70', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-21 05:15:06', '2025-05-21 05:15:06'),
(24, 'leonard miller', 'len.miller15@yahoo.com', 'e666eeea869d2e8db3ea467ef6fa2918', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-21 13:43:05', '2025-05-21 13:43:05'),
(25, 'Antonio Mason', 'mason_antonio@outlook.com', 'b8bf9d910d56ce0d2d712c8000d52c0b', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-21 23:30:07', '2025-05-21 23:30:07'),
(26, 'Glenwood Stancil', 'StancilG@gmail.com', '83d97e9a47ec972ac7fbc951e6ba77f2', '', 0, 2, 1, 1, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-22 19:03:23', '2025-05-22 19:06:55'),
(27, 'JOHN WOGAN', 'shirtsunique365@gmail.com', '29fa9d026efe5de90320b110e07d48e5', 'uploads/users/user_27/profile/1747997559_6776f8db6ea2d6cb0a77.jpg', 0, 2, 1, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-05-23 10:42:04', '2025-05-25 11:18:03'),
(28, 'Mr Felix', 'dynamicaipro25@gmail.com', '77e1fd2c9f6a4cb60f59efb1ed51fd4b', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-06-03 10:04:05', '2025-11-30 15:22:31'),
(29, 'Arsalan Khan', 'mraktrader7@gmail.com', '8d7c1cafcd73ab1d9ced0d1e202a8c7e', '', 0, 2, 1, 1, 0, 1, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-06-03 19:41:37', '2025-11-30 15:01:13'),
(30, 'Frank Sullivan', 'sullivanfs@aol.com', 'c6c160c6faee418b1a04e72d71f77681', '', 0, 2, 1, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-06-05 22:49:07', '2025-06-05 22:59:07'),
(31, 'Benjamin Seow', 'bseow13@gmail.com', 'bb65305a67d6d2f0c22c3431d7e839a2', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-06-07 11:15:06', '2025-06-07 11:15:06'),
(32, 'Steinar Reilstad', 'steire@gmail.com', '129e4db2a4c95eccd806a055df6bc681', '', 0, 2, 1, 1, 0, 1, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2025-10-13 07:18:35', '2025-10-13 07:18:35'),
(33, 'Gerardo Ramirez Cespedes', 'garcespedes@gmail.com', 'cab654befc05f56f6a5093f0a6a62759', 'uploads/users/user_33/profile/1758812268_bdbcca83a1e90a1e0a08.png', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2025-09-25 07:43:53', '2025-09-25 07:43:53'),
(34, 'Lacey McNeil', 'mymomma1975@gmail.com', '95a89764e269d5c055ae45cbbd4230dd', '', 0, 2, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2025-10-06 11:58:50', '2025-10-06 11:58:50'),
(35, ' ', 'Successtargt@gmail.com', 'eb754ccafd4705986530b93eb49014a2', '', 0, 2, 1, 1, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-10-24 07:24:26', '2025-10-24 07:28:05'),
(36, 'Michael Winston', 'webtools@mikewinston.com', '03661048396ff52299d09ca53c3af595', 'uploads/users/user_36/profile/1763028192_bcd4592be7d40b750281.png', 0, 2, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, '2025-11-06 05:34:37', '2025-11-06 05:34:37'),
(37, 'Charles Anderson', 'cdachef@gmail.com', 'f0f3c442c2f0c5a1bd13b7238ca9a42c', '', 0, 2, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2025-11-06 05:38:02', '2025-11-06 05:38:02'),
(38, 'Des Grech', 'Dgrech704@gmail.com', '842e2f4dc10151a8af6c7025b8301c37', '', 0, 2, 1, 0, 1, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2025-11-06 10:05:31', '2025-11-06 10:05:31'),
(39, 'Andre Chandler', 'andrchand@yahoo.com', '5c211802a7bda26939ea9418ec551670', '', 0, 2, 1, 1, 0, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, '2025-12-08 11:50:14', '2025-12-08 11:50:14'),
(40, 'TATEK ESHETE', 'tatatech20@gmail.com', 'c6cab01c0040dc45c95ab6138295526b', 'uploads/users/user_40/profile/1765457578_8845a404a57884dcb101.png', 0, 2, 1, 1, 0, 1, 0, 0, 1, 1, 0, 0, 0, 0, 1, 1, 0, 0, 0, 1, 0, '2025-12-11 07:31:01', '2025-12-11 07:31:01'),
(41, 'Remedytaxservices', 'remedytaxservices1@gmail.com', 'ee31a5792f5fa0b5319e224fdf353952', '', 0, 2, 1, 1, 0, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 40, '2026-02-27 13:26:50', '2026-02-27 13:26:50'),
(42, 'rstheodore', 'rstheodore36@gmail.com', '8dd43ae0638e1ce2690e2e3cfa653923', '', 0, 2, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-04-20 10:30:39', '2026-04-20 10:30:39');

-- --------------------------------------------------------

--
-- Table structure for table `users_old`
--

CREATE TABLE `users_old` (
  `u_id` int NOT NULL,
  `u_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_pic` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `u_firsttime` tinyint NOT NULL,
  `u_type` tinyint NOT NULL COMMENT '1-Admin,2-Users,3-Team Member, 4-Client, 5-Reseller',
  `u_status` tinyint NOT NULL COMMENT '1-Active,2-InActive,3-Suspicious, 4-none-Suspicious',
  `is_fe` int NOT NULL,
  `is_fe_golden` int NOT NULL,
  `is_oto1` int NOT NULL,
  `is_oto1_gold` int NOT NULL,
  `is_oto2` int NOT NULL,
  `is_oto2_gold` int NOT NULL,
  `is_oto3` int NOT NULL,
  `is_oto3_gold` int NOT NULL,
  `is_oto4` int NOT NULL,
  `is_oto5` int NOT NULL,
  `is_oto5_gold` int NOT NULL,
  `is_oto6` int NOT NULL,
  `is_oto7` int NOT NULL,
  `is_oto8` int NOT NULL,
  `is_oto9` int NOT NULL,
  `is_oto10` int NOT NULL,
  `is_oto11` int NOT NULL,
  `u_parentid` int NOT NULL DEFAULT '0' COMMENT 'default = 0',
  `u_purchaseddate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `u_planupdate_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `users_old`
--

INSERT INTO `users_old` (`u_id`, `u_name`, `u_email`, `u_password`, `u_pic`, `u_firsttime`, `u_type`, `u_status`, `is_fe`, `is_fe_golden`, `is_oto1`, `is_oto1_gold`, `is_oto2`, `is_oto2_gold`, `is_oto3`, `is_oto3_gold`, `is_oto4`, `is_oto5`, `is_oto5_gold`, `is_oto6`, `is_oto7`, `is_oto8`, `is_oto9`, `is_oto10`, `is_oto11`, `u_parentid`, `u_purchaseddate`, `u_planupdate_date`) VALUES
(1, 'Ana', 'admin@bizmail.com', 'cda8adc0799cf0ceed88f6b6152d04c3', '', 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-03-12 16:19:55', '2025-03-12 16:19:55'),
(2, 'Saifiyan', 'saifiyan.shaikh@pixelnx.com', '202cb962ac59075b964b07152d234b70', 'uploads/users/user_2/profile/1742217387_078f306b7aec629ed94a.jpg', 1, 2, 1, 1, 0, 0, 1, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2025-04-04 12:57:19', '2025-04-15 10:42:55');

-- --------------------------------------------------------

--
-- Table structure for table `user_records`
--

CREATE TABLE `user_records` (
  `ur_id` int NOT NULL,
  `recdata` text NOT NULL,
  `recemail` varchar(255) NOT NULL,
  `event` varchar(255) NOT NULL,
  `product_id` varchar(256) NOT NULL,
  `recdate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_records`
--

INSERT INTO `user_records` (`ur_id`, `recdata`, `recemail`, `event`, `product_id`, `recdate`) VALUES
(1, '{\"ccustname\":\"test user\",\"ccustemail\":\"ipncheck15@mailinator.com\",\"cproditem\":\"418125\"}', 'ipncheck15@mailinator.com', 'jvzoo', '418125', '2025-05-19 10:09:53'),
(2, '{\"ccustname\":\"nitesh\",\"ccustemail\":\"nitesh.modi@pixelnx.com\",\"cproditem\":\"418125\",\"ctransamount\":\"10\",\"cprodtitle\":\"SmartInbox FE\",\"ctransaction\":\"SALE\"}', 'nitesh.modi@pixelnx.com', 'jvzoo', '418125', '2025-05-19 10:29:24'),
(3, '{\"ccustname\":\"test user\",\"ccustemail\":\"ipncheck16@mailinator.com\",\"cproditem\":\"418125\"}', 'ipncheck16@mailinator.com', 'jvzoo', '418125', '2025-05-19 10:30:58'),
(4, '{\"ccustname\":\"test user\",\"ccustemail\":\"ipncheck16@mailinator.com\",\"cproditem\":\"418419\"}', 'ipncheck16@mailinator.com', 'jvzoo', '418419', '2025-05-19 10:37:02'),
(5, '{\"ccustname\":\"test user\",\"ccustemail\":\"ipncheck16@mailinator.com\",\"cproditem\":\"418421\"}', 'ipncheck16@mailinator.com', 'jvzoo', '418421', '2025-05-19 10:46:57'),
(6, '{\"ccustname\":\"nitesh\",\"ccustemail\":\"nitesh.modi@pixelnx.com\",\"cproditem\":\"418125\",\"ctransamount\":\"10\",\"cprodtitle\":\"SmartInbox FE\",\"ctransaction\":\"SALE\"}', 'nitesh.modi@pixelnx.com', 'jvzoo', '418125', '2025-05-19 11:12:06'),
(7, '{\"ccustname\":\"nitesh\",\"ccustemail\":\"nitesh.modi@pixelnx.com\",\"cproditem\":\"418125\",\"ctransamount\":\"10\",\"cprodtitle\":\"SmartInbox FE\",\"ctransaction\":\"SALE\"}', 'nitesh.modi@pixelnx.com', 'jvzoo', '418125', '2025-05-19 11:19:09'),
(8, '{\"ccustname\":\"test user\",\"ccustemail\":\"ipncheck16@mailinator.com\",\"cproditem\":\"418423\"}', 'ipncheck16@mailinator.com', 'jvzoo', '418423', '2025-05-19 11:30:45'),
(9, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"team@levrige.com\",\"ccustname\":\"Brett Ingram\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"7515\",\"ctransamount\":\"1.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"A3WNBLYN8KTJRWMQQ\",\"ctranstime\":\"1747659333\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"177F5178\"}', 'team@levrige.com', 'jvzoo', '418125', '2025-05-19 12:55:39'),
(10, '{\"ccustname\":\"nitesh\",\"ccustemail\":\"nitesh.modi@pixelnx.com\",\"cproditem\":\"418125\",\"ctransamount\":\"10\",\"cprodtitle\":\"Smartinbox FE\",\"ctransaction\":\"SALE\"}', 'nitesh.modi@pixelnx.com', 'jvzoo', '418125', '2025-05-19 16:43:31'),
(11, '{\"ccustname\":\"nitesh\",\"ccustemail\":\"nitesh.modi@pixelnx.com\",\"cproditem\":\"418125\",\"ctransamount\":\"10\",\"cprodtitle\":\"Smartinbox FE\",\"ctransaction\":\"SALE\"}', 'nitesh.modi@pixelnx.com', 'jvzoo', '418125', '2025-05-19 16:44:46'),
(12, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"81821EYZWRVU1ARY3\",\"ctranstime\":\"1747674310\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"B9D000C6\"}', 'bobadermann@ymail.com', 'jvzoo', '418125', '2025-05-19 17:05:16'),
(13, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"QF96FW1VW87PQ13WQ\",\"ctranstime\":\"1747675265\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"1AE757AF\"}', 'bobadermann@ymail.com', 'jvzoo', '418419', '2025-05-19 17:21:11'),
(14, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"E78RYY9FIKAN9DFN7\",\"ctranstime\":\"1747676172\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"A0F5377B\"}', 'bobadermann@ymail.com', 'jvzoo', '418421', '2025-05-19 17:36:17'),
(15, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"TXJ228XL9OKO81SPZ\",\"ctranstime\":\"1747676915\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"1C2619A1\"}', 'bobadermann@ymail.com', 'jvzoo', '418423', '2025-05-19 17:48:40'),
(16, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"swissjack95@gmail.com\",\"ccustname\":\"Jack Smith\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"4AA54920J09603804\",\"ctranstime\":\"1747679583\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"E1037A6E\"}', 'swissjack95@gmail.com', 'jvzoo', '418125', '2025-05-19 18:35:04'),
(17, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"swissjack95@gmail.com\",\"ccustname\":\"Jack Smith\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"08C64449MV613453K\",\"ctranstime\":\"1747679816\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"5375E73D\"}', 'swissjack95@gmail.com', 'jvzoo', '418419', '2025-05-19 18:38:04'),
(18, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"alohaearl@me.com\",\"ccustname\":\"earl adkins\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"265891\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"8TJ272028Y6149828\",\"ctranstime\":\"1747681642\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"C3DD204F\"}', 'alohaearl@me.com', 'jvzoo', '418125', '2025-05-19 19:09:05'),
(19, '{\"caffitid\":\"notify\",\"ccustcc\":\"GB\",\"ccustemail\":\"koolvibesphotostudio@gmail.com\",\"ccustname\":\"Mr Koolvibes Hines\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"0KE58155U2029070K\",\"ctranstime\":\"1747696490\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"8EE19988\"}', 'koolvibesphotostudio@gmail.com', 'jvzoo', '418125', '2025-05-19 23:16:03'),
(20, '{\"caffitid\":\"notify\",\"ccustcc\":\"US\",\"ccustemail\":\"mybusiness11449@gmail.com\",\"ccustname\":\"Richard Thompson\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"688485076N085370E\",\"ctranstime\":\"1747715984\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"79C04A35\"}', 'mybusiness11449@gmail.com', 'jvzoo', '418125', '2025-05-20 04:41:06'),
(21, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"equinetours@jps.net\",\"ccustname\":\"Potato Richardson\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"265891\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"P9FBCUJN3Q2ER90BU\",\"ctranstime\":\"1747717912\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"6A408E19\"}', 'equinetours@jps.net', 'jvzoo', '418125', '2025-05-20 05:11:58'),
(22, '{\"caffitid\":\"notify\",\"ccustcc\":\"IN\",\"ccustemail\":\"catalogmaker01@gmail.com\",\"ccustname\":\"Ashok Patel\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"20G3518219500380B\",\"ctranstime\":\"1747721459\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"034B136A\"}', 'catalogmaker01@gmail.com', 'jvzoo', '418125', '2025-05-20 06:12:06'),
(23, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418425\",\"cprodtitle\":\"Smart Inbox Biz Domains Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"47.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"OPBSNW8U3YQ4AAZSN\",\"ctranstime\":\"1747731677\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"CE24871B\"}', 'bobadermann@ymail.com', 'jvzoo', '418425', '2025-05-20 09:01:23'),
(24, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418427\",\"cprodtitle\":\"Smart Inbox DFY\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"67.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"CRASDMKCB9622JM8U\",\"ctranstime\":\"1747733221\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"399C938C\"}', 'bobadermann@ymail.com', 'jvzoo', '418427', '2025-05-20 09:27:08'),
(25, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"bobadermann@ymail.com\",\"ccustname\":\"Rudiger Adermann\",\"ccuststate\":\"\",\"cproditem\":\"418429\",\"cprodtitle\":\"Smart Inbox AGENCY\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"10103\",\"ctransamount\":\"97.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"Y3SBUGZ1HMJC9KA3B\",\"ctranstime\":\"1747734805\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"B216941A\"}', 'bobadermann@ymail.com', 'jvzoo', '418429', '2025-05-20 09:53:31'),
(26, '{\"caffitid\":\"notify\",\"ccustcc\":\"US\",\"ccustemail\":\"thedidyouknowagency@gmail.com\",\"ccustname\":\"Timothy Egeland\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"37902196YM660661B\",\"ctranstime\":\"1747739222\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"D250C79A\"}', 'thedidyouknowagency@gmail.com', 'jvzoo', '418125', '2025-05-20 11:09:07'),
(27, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"donnelleechandler@gmail.com\",\"ccustname\":\"Donnelle Chandler\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"3KR95220C1487100D\",\"ctranstime\":\"1747764600\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"E67746D0\"}', 'donnelleechandler@gmail.com', 'jvzoo', '418125', '2025-05-20 18:11:06'),
(28, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"partners@jkcandassociates.com\",\"ccustname\":\" \",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"73053871BD886515F\",\"ctranstime\":\"1747783677\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"AC17874E\"}', 'partners@jkcandassociates.com', 'jvzoo', '418125', '2025-05-20 23:29:06'),
(29, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"partners@jkcandassociates.com\",\"ccustname\":\" \",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"87581458NE631471L\",\"ctranstime\":\"1747784011\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"749B0784\"}', 'partners@jkcandassociates.com', 'jvzoo', '418421', '2025-05-20 23:35:07'),
(30, '{\"caffitid\":\"\",\"ccustcc\":\"AU\",\"ccustemail\":\"len.miller15@yahoo.com\",\"ccustname\":\"leonard miller\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"1373737\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"3XL882927A438202X\",\"ctranstime\":\"1747834865\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"784403B6\"}', 'len.miller15@yahoo.com', 'jvzoo', '418125', '2025-05-21 13:43:05'),
(31, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"mason_antonio@outlook.com\",\"ccustname\":\"Antonio Mason\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"1NL74569WU7139804\",\"ctranstime\":\"1747870097\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"45944C10\"}', 'mason_antonio@outlook.com', 'jvzoo', '418125', '2025-05-21 23:30:07'),
(32, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"StancilG@gmail.com\",\"ccustname\":\"Glenwood Stancil\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"A1ZVSMPLAP24FN1ZH\",\"ctranstime\":\"1747940597\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"1063FC62\"}', 'StancilG@gmail.com', 'jvzoo', '418125', '2025-05-22 19:03:23'),
(33, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"StancilG@gmail.com\",\"ccustname\":\"Glenwood Stancil\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"PTZLQCK5ERH4O4BX2\",\"ctranstime\":\"1747940681\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"BA3AACCC\"}', 'StancilG@gmail.com', 'jvzoo', '418419', '2025-05-22 19:04:48'),
(34, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"StancilG@gmail.com\",\"ccustname\":\"Glenwood Stancil\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"HEBB1JLPASVMKQKFH\",\"ctranstime\":\"1747940741\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"7E33D3F0\"}', 'StancilG@gmail.com', 'jvzoo', '418421', '2025-05-22 19:05:46'),
(35, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"StancilG@gmail.com\",\"ccustname\":\"Glenwood Stancil\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"KIRCS4AARRGYK3E8P\",\"ctranstime\":\"1747940809\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"8A7636A6\"}', 'StancilG@gmail.com', 'jvzoo', '418423', '2025-05-22 19:06:55'),
(36, '{\"caffitid\":\"\",\"ccustcc\":\"IE\",\"ccustemail\":\"shirtsunique365@gmail.com\",\"ccustname\":\"JOHN WOGAN\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"94F35174AR656204E\",\"ctranstime\":\"1747996846\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"C595237E\"}', 'shirtsunique365@gmail.com', 'jvzoo', '418125', '2025-05-23 10:42:04'),
(37, '{\"caffitid\":\"\",\"ccustcc\":\"IE\",\"ccustemail\":\"shirtsunique365@gmail.com\",\"ccustname\":\"JOHN WOGAN\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"0EE90258SW082825C\",\"ctranstime\":\"1747997183\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"B857B4A3\"}', 'shirtsunique365@gmail.com', 'jvzoo', '418419', '2025-05-23 10:48:05'),
(38, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"mybusiness11449@gmail.com\",\"ccustname\":\"Richard Thompson\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2462059\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"0SS87874B5880731H\",\"ctranstime\":\"1748025132\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"154524D6\"}', 'mybusiness11449@gmail.com', 'jvzoo', '418125', '2025-05-23 18:35:06'),
(39, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"mybusiness11449@gmail.com\",\"ccustname\":\"Richard Thompson\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2462059\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"4G438819WA653410X\",\"ctranstime\":\"1748025487\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"B06019E7\"}', 'mybusiness11449@gmail.com', 'jvzoo', '418421', '2025-05-23 18:40:06'),
(40, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"mybusiness11449@gmail.com\",\"ccustname\":\"Richard Thompson\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2462059\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"5D040120S1064081R\",\"ctranstime\":\"1748025628\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"F3E3FF55\"}', 'mybusiness11449@gmail.com', 'jvzoo', '418423', '2025-05-23 18:42:06'),
(41, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"mybusiness11449@gmail.com\",\"ccustname\":\"Richard Thompson\",\"ccuststate\":\"\",\"cproditem\":\"418425\",\"cprodtitle\":\"Smart Inbox Biz Domains Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2462059\",\"ctransamount\":\"47.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"08K27337UD5953210\",\"ctranstime\":\"1748025811\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"95D8532A\"}', 'mybusiness11449@gmail.com', 'jvzoo', '418425', '2025-05-23 18:45:06'),
(42, '{\"caffitid\":\"\",\"ccustcc\":\"IE\",\"ccustemail\":\"shirtsunique365@gmail.com\",\"ccustname\":\"JOHN WOGAN\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"3KK48085PE139953W\",\"ctranstime\":\"1748171789\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"F7B81B5F\"}', 'shirtsunique365@gmail.com', 'jvzoo', '418421', '2025-05-25 11:18:03'),
(43, '{\"caffitid\":\"notify\",\"ccustcc\":\"IN\",\"ccustemail\":\"catalogmaker01@gmail.com\",\"ccustname\":\"Ashok Patel\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"20G3518219500380B\",\"ctranstime\":\"1747721459\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"67EF0AFA\"}', 'catalogmaker01@gmail.com', 'jvzoo', '418125', '2025-06-02 04:24:59'),
(44, '{\"caffitid\":\"\",\"ccustcc\":\"GB\",\"ccustemail\":\"dynamicaipro25@gmail.com\",\"ccustname\":\"Mr Felix\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"46156\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"9GM88402FM070451M\",\"ctranstime\":\"1748944920\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"B5C05512\"}', 'dynamicaipro25@gmail.com', 'jvzoo', '418125', '2025-06-03 10:04:05'),
(45, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"F6ZMITUG4O17R8TE5\",\"ctranstime\":\"1748979692\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"6419BB13\"}', 'mraktrader7@gmail.com', 'jvzoo', '418125', '2025-06-03 19:41:37'),
(46, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"DE6JOUDPZ7V0WR7NZ\",\"ctranstime\":\"1748979728\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"F002705A\"}', 'mraktrader7@gmail.com', 'jvzoo', '418419', '2025-06-03 19:42:13'),
(47, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"4868ZJF8LHKSRQ2MF\",\"ctranstime\":\"1748980162\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"0672D418\"}', 'mraktrader7@gmail.com', 'jvzoo', '418421', '2025-06-03 19:49:26'),
(48, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"X4EBPVUL6Y8NTZQFR\",\"ctranstime\":\"1748980207\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"2A53BB6E\"}', 'mraktrader7@gmail.com', 'jvzoo', '418423', '2025-06-03 19:50:12'),
(49, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418425\",\"cprodtitle\":\"Smart Inbox Biz Domains Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"47.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"WJUZ96OC7RI9NI6Y8\",\"ctranstime\":\"1748980259\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"AE77CE97\"}', 'mraktrader7@gmail.com', 'jvzoo', '418425', '2025-06-03 19:51:04'),
(50, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"sullivanfs@aol.com\",\"ccustname\":\"Frank Sullivan\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"31255\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"2M843340B9190620C\",\"ctranstime\":\"1749163543\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"84FBBCA0\"}', 'sullivanfs@aol.com', 'jvzoo', '418125', '2025-06-05 22:49:07'),
(51, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"sullivanfs@aol.com\",\"ccustname\":\"Frank Sullivan\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"31255\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"9RE080773T4105236\",\"ctranstime\":\"1749163975\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"9112029C\"}', 'sullivanfs@aol.com', 'jvzoo', '418419', '2025-06-05 22:54:08'),
(52, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"sullivanfs@aol.com\",\"ccustname\":\"Frank Sullivan\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"31255\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"0XY27509AM4008710\",\"ctranstime\":\"1749164270\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"BA528319\"}', 'sullivanfs@aol.com', 'jvzoo', '418421', '2025-06-05 22:59:07'),
(53, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"X4EBPVUL6Y8NTZQFR\",\"ctranstime\":\"1748980207\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"317842F2\"}', 'mraktrader7@gmail.com', 'jvzoo', '418423', '2025-06-06 14:57:47'),
(54, '{\"caffitid\":\"\",\"ccustcc\":\"SG\",\"ccustemail\":\"bseow13@gmail.com\",\"ccustname\":\"Benjamin Seow\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"300377\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"5VL62923SA805122P\",\"ctranstime\":\"1749294837\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"22BDE74E\"}', 'bseow13@gmail.com', 'jvzoo', '418125', '2025-06-07 11:15:06'),
(55, '{\"caffitid\":\"\",\"ccustcc\":\"GB\",\"ccustemail\":\"dynamicaipro25@gmail.com\",\"ccustname\":\"Mr Felix\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"46156\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"9GM88402FM070451M\",\"ctranstime\":\"1748944920\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"027E4E24\"}', 'dynamicaipro25@gmail.com', 'jvzoo', '418125', '2025-06-18 04:24:58'),
(56, '{\"caffitid\":\"\",\"ccustcc\":\"GB\",\"ccustemail\":\"dynamicaipro25@gmail.com\",\"ccustname\":\"Mr Felix\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"46156\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"9GM88402FM070451M\",\"ctranstime\":\"1748944920\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"027E4E24\"}', 'dynamicaipro25@gmail.com', 'jvzoo', '418125', '2025-06-18 04:28:09'),
(57, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"4868ZJF8LHKSRQ2MF\",\"ctranstime\":\"1748980162\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"E48B9269\"}', 'mraktrader7@gmail.com', 'jvzoo', '418421', '2025-06-23 16:18:33'),
(58, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418425\",\"cprodtitle\":\"Smart Inbox Biz Domains Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"47.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"WJUZ96OC7RI9NI6Y8\",\"ctranstime\":\"1748980259\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"70D137D8\"}', 'mraktrader7@gmail.com', 'jvzoo', '418425', '2025-06-23 16:18:34'),
(59, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"DE6JOUDPZ7V0WR7NZ\",\"ctranstime\":\"1748979728\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"C6429F9B\"}', 'mraktrader7@gmail.com', 'jvzoo', '418419', '2025-07-11 18:52:58'),
(60, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"F6ZMITUG4O17R8TE5\",\"ctranstime\":\"1748979692\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"119A9631\"}', 'mraktrader7@gmail.com', 'jvzoo', '418125', '2025-07-11 18:53:02'),
(61, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"Successtargt@gmail.com\",\"ccustname\":\" \",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2940\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"1RC42127UF949684M\",\"ctranstime\":\"1761290655\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"F58565ED\"}', 'Successtargt@gmail.com', 'jvzoo', '418125', '2025-10-24 07:24:26'),
(62, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"Successtargt@gmail.com\",\"ccustname\":\" \",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2940\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"56Y821721H789970G\",\"ctranstime\":\"1761290748\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"4AD2645E\"}', 'Successtargt@gmail.com', 'jvzoo', '418421', '2025-10-24 07:26:00'),
(63, '{\"caffitid\":\"\",\"ccustcc\":\"US\",\"ccustemail\":\"Successtargt@gmail.com\",\"ccustname\":\" \",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"SALE\",\"ctransaffiliate\":\"2940\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"31X10062UA215824W\",\"ctranstime\":\"1761290790\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"E2FA1D02\"}', 'Successtargt@gmail.com', 'jvzoo', '418421', '2025-10-24 07:28:05'),
(64, '{\"caffitid\":\"notify\",\"ccustcc\":\"IN\",\"ccustemail\":\"catalogmaker01@gmail.com\",\"ccustname\":\"Ashok Patel\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"1\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"20G3518219500380B\",\"ctranstime\":\"1747721459\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"67EF0AFA\"}', 'catalogmaker01@gmail.com', 'jvzoo', '418125', '2025-11-16 15:21:36'),
(65, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418419\",\"cprodtitle\":\"Smart Inbox PRO Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"DE6JOUDPZ7V0WR7NZ\",\"ctranstime\":\"1748979728\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"C6429F9B\"}', 'mraktrader7@gmail.com', 'jvzoo', '418419', '2025-11-30 15:00:21'),
(66, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418425\",\"cprodtitle\":\"Smart Inbox Biz Domains Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"47.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"WJUZ96OC7RI9NI6Y8\",\"ctranstime\":\"1748980259\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"70D137D8\"}', 'mraktrader7@gmail.com', 'jvzoo', '418425', '2025-11-30 15:00:24'),
(67, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418421\",\"cprodtitle\":\"Smart Inbox MAX Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"4868ZJF8LHKSRQ2MF\",\"ctranstime\":\"1748980162\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"E48B9269\"}', 'mraktrader7@gmail.com', 'jvzoo', '418421', '2025-11-30 15:00:43'),
(68, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"F6ZMITUG4O17R8TE5\",\"ctranstime\":\"1748979692\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"119A9631\"}', 'mraktrader7@gmail.com', 'jvzoo', '418125', '2025-11-30 15:01:09'),
(69, '{\"caffitid\":\"\",\"ccustcc\":\"IL\",\"ccustemail\":\"mraktrader7@gmail.com\",\"ccustname\":\"Arsalan Khan\",\"ccuststate\":\"\",\"cproditem\":\"418423\",\"cprodtitle\":\"Smart Inbox ENTERPRISE Upgrade\",\"cprodtype\":\"RECURRING\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"0\",\"ctransamount\":\"37.00\",\"ctranspaymentmethod\":\"STRP\",\"ctransreceipt\":\"X4EBPVUL6Y8NTZQFR\",\"ctranstime\":\"1748980207\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"317842F2\"}', 'mraktrader7@gmail.com', 'jvzoo', '418423', '2025-11-30 15:01:13'),
(70, '{\"caffitid\":\"\",\"ccustcc\":\"GB\",\"ccustemail\":\"dynamicaipro25@gmail.com\",\"ccustname\":\"Mr Felix\",\"ccuststate\":\"\",\"cproditem\":\"418125\",\"cprodtitle\":\"Smart Inbox\",\"cprodtype\":\"STANDARD\",\"ctransaction\":\"RFND\",\"ctransaffiliate\":\"46156\",\"ctransamount\":\"27.00\",\"ctranspaymentmethod\":\"PYPL\",\"ctransreceipt\":\"9GM88402FM070451M\",\"ctranstime\":\"1748944920\",\"ctransvendor\":\"7515\",\"cupsellreceipt\":\"\",\"cvendthru\":\"\",\"cverify\":\"027E4E24\"}', 'dynamicaipro25@gmail.com', 'jvzoo', '418125', '2025-11-30 15:22:31');

-- --------------------------------------------------------

--
-- Table structure for table `u_plans`
--

CREATE TABLE `u_plans` (
  `id` int NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `db_col` varchar(20) NOT NULL,
  `activated` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `u_plans`
--

INSERT INTO `u_plans` (`id`, `product_id`, `title`, `name`, `db_col`, `activated`) VALUES
(1, '', 'FE', 'Front End', 'is_fe', 1),
(2, '', 'OTO1', 'Pro', 'is_oto1', 1),
(3, '', 'OTO1', 'Pro Gold', 'is_oto1_gold', 1),
(4, '', 'OTO2', 'Max ', 'is_oto2', 1),
(5, '', 'OTO2', 'Max Gold', 'is_oto2_gold', 1),
(6, '', 'OTO3', 'Enterprise', 'is_oto3', 1),
(7, '', 'OTO3', 'Enterprise Gold', 'is_oto3_gold', 1),
(8, '', 'OTO4', 'Biz Domains (Domain selling script)', 'is_oto4', 1),
(9, '', 'OTO5', 'DFY', 'is_oto5', 1),
(10, '', 'OTO5', 'DFY Gold', 'is_oto5_gold', 1),
(11, '', 'OTO6', 'Agency', 'is_oto6', 1),
(12, '', 'OTO7', 'Reseller', 'is_oto7', 1),
(13, '', 'OTO8', 'White Label', 'is_oto8', 1),
(14, '', 'FE Golden', 'FE Golden', 'is_fe_golden', 1),
(15, '', 'OTO9', 'VIP', 'is_oto9', 1),
(16, '', 'OTO10', 'Turbo', 'is_oto10', 1),
(17, '', 'OTO11', 'Beast', 'is_oto11', 1);

-- --------------------------------------------------------

--
-- Table structure for table `u_plans_old`
--

CREATE TABLE `u_plans_old` (
  `id` int NOT NULL,
  `product_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `db_col` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `activated` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `u_plans_old`
--

INSERT INTO `u_plans_old` (`id`, `product_id`, `title`, `name`, `db_col`, `activated`) VALUES
(1, '', 'FE', 'Front End', 'is_fe', 1),
(2, '', 'OTO1', 'Pro | Pro Gold', 'is_oto1', 1),
(3, '', 'OTO2', 'Max | Max Gold', 'is_oto2', 1),
(4, '', 'OTO3', 'Enterprise | enterprise Gold', 'is_oto3', 1),
(5, '', 'OTO4', 'Biz Domains (Domain selling script)', 'is_oto4', 1),
(6, '', 'OTO5', 'DFY | DFY Gold', 'is_oto5', 1),
(7, '', 'OTO6', 'Agency', 'is_oto6', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domain_selling`
--
ALTER TABLE `domain_selling`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emails`
--
ALTER TABLE `emails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `users_old`
--
ALTER TABLE `users_old`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `user_records`
--
ALTER TABLE `user_records`
  ADD PRIMARY KEY (`ur_id`);

--
-- Indexes for table `u_plans`
--
ALTER TABLE `u_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `u_plans_old`
--
ALTER TABLE `u_plans_old`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `domains`
--
ALTER TABLE `domains`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `domain_selling`
--
ALTER TABLE `domain_selling`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `emails`
--
ALTER TABLE `emails`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `users_old`
--
ALTER TABLE `users_old`
  MODIFY `u_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_records`
--
ALTER TABLE `user_records`
  MODIFY `ur_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `u_plans`
--
ALTER TABLE `u_plans`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `u_plans_old`
--
ALTER TABLE `u_plans_old`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
