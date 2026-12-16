adet=0
while True:
    say=int(input("Bir sayı giriniz"))
    if say==5:
        break
    else:
        adet+=1
print("5 sayısı girildi. Döngü sona erdi",adet,"sayı girildi")