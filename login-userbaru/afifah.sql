/*
 Navicat Premium Data Transfer

 Source Server         : 192.168.0.95
 Source Server Type    : MySQL
 Source Server Version : 80011
 Source Host           : 127.0.0.1:3306
 Source Schema         : afifah

 Target Server Type    : MySQL
 Target Server Version : 80011
 File Encoding         : 65001

 Date: 23/09/2025 10:22:56
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for akun
-- ----------------------------
DROP TABLE IF EXISTS `akun`;
CREATE TABLE `akun`  (
  `username` varchar(18) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `password` text CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL,
  `nama` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`username`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of akun
-- ----------------------------
INSERT INTO `akun` VALUES ('afifah', '827ccb0eea8a706c4c34a16891f84e7b', 'afifah');
INSERT INTO `akun` VALUES ('asd', '7815696ecbf1c96e6894b779456d330e', 'asd');
INSERT INTO `akun` VALUES ('qwe', '76d80224611fc919a5d54f0ff9fba446', 'qwe');
INSERT INTO `akun` VALUES ('zxc', '5fa72358f0b4fb4f2c5d7de8c9a41846', 'zxc');

-- ----------------------------
-- Table structure for biodata
-- ----------------------------
DROP TABLE IF EXISTS `biodata`;
CREATE TABLE `biodata`  (
  `username` varchar(18) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `tmplahir` varchar(100) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL,
  `tgllahir` date NULL DEFAULT NULL,
  PRIMARY KEY (`username`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8 COLLATE = utf8_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of biodata
-- ----------------------------
INSERT INTO `biodata` VALUES ('afifah', 'afifah', 'gresik', '2025-09-23');
INSERT INTO `biodata` VALUES ('asd', 'asd', 'gresik', '2025-09-23');
INSERT INTO `biodata` VALUES ('qwe', 'qwe', 'gresik', '2025-09-23');
INSERT INTO `biodata` VALUES ('zxc', 'zxc', 'gresik', '2025-09-23');

SET FOREIGN_KEY_CHECKS = 1;
