#include <iostream>
using namespace std;

int main(int argc, char *argv[]) {
  system("chcp 1252");
  system("cls");
  cout<<"Podaj imiê: ";
  string zmienna;
  cin>>zmienna;
  cout<<"Witaj "<<zmienna<<endl;
  cout<<"Podaj wiek: ";
  int liczba;
  cin>>liczba;
  if(liczba<0) {
    cout<<"Wróæ gdy siê urodzisz!";
  } else if(liczba<7){
      cout<<"Ale jesteœ kidem :p";
  } else if(liczba<15){
      cout<<"O masz mniej ni¿ 15 lol";
  } else {
      cout<<"Czas ma C++! ";
      for(int i=0;i<10;i++) {
        cout<<"za zmienn¹";
      }
  }

  getchar();
  getchar();
  getchar();
  getchar();

  return 0;
}
