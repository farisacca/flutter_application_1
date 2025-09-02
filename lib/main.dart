import 'package:flutter/material.dart';

void main() {
  runApp(const MainApp());
}


class MainApp extends StatelessWidget {
  const MainApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Flutter Applications',
      debugShowCheckedModeBanner: false,
      home: Scaffold(
        appBar: AppBar(title: Text('Aplikasi Baru.!!', style: TextStyle(fontSize: 24, color: Colors.purple ))),
        body: Center(
          child: Text(
            'Selamat Datang di Aplikasi Baru !!',
            style: TextStyle(fontSize: 24, color: Colors.blue ),
          )
        )
      )
    );
  }
}